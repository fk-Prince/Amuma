<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\SigninRequest;
use App\Http\Requests\Auth\SignupRequest;
use App\Http\Requests\SubscriptionRequest;
use App\Service\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    private AuthService $authService;
    private string $secretKey;
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
        $this->secretKey = env('XENDIT_SECRET_KEY');
    }

    /**
     * user login params<email,password>
     */
    public function login(SigninRequest $request)
    {
        $payload = $request->validated();

        return $this->authService->login($payload);
    }

    /**
     * user register todo 
     */
    public function register(SignupRequest $request) {}



    public function chargeCard(SubscriptionRequest $request)
    {
        $encoded = base64_encode($this->secretKey . ':');

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $encoded,
            'Content-Type'  => 'application/json',
        ])->post('https://api.xendit.co/credit_card_charges', [
            'token_id'    => $request->token_id,
            'external_id' => 'charge-' . uniqid(),
            'authentication_id' => $request->authentication_id,
            'amount'      => $request->amount,
            'capture'     => true,
            'descriptor'  => 'My App Payment',
            'currency'    => 'PHP',
        ]);

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => $response->json('message') ?? 'Charge failed.',
                'error'   => $response->json(),
            ], $response->status());
        }

        $charge = $response->json();


        return response()->json([
            'success'   => true,
            'charge_id' => $charge['id'],
            'status'    => $charge['status'],
            'amount'    => $charge['capture_amount'],
            'charge'    => $charge,
        ]);
    }
}
