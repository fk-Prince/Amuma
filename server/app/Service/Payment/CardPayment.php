<?php

namespace App\Service\Payment;

use App\Interface\IPaymentMethod;
use App\Models\User;
use App\Service\SubscriptionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


class CardPayment implements IPaymentMethod
{
    private string $secretKey;
    private SubscriptionService $subscriptionService;
    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->secretKey = env('XENDIT_SECRET_KEY');
        $this->subscriptionService =  $subscriptionService;
    }


    public function createInvoice(array $payload)
    {
        Log::info("CARD");
        $subscription = $this->subscriptionService->createSubscription($payload);

        $user = User::first();
        $reference = (string) Str::uuid();
        $encoded = base64_encode($this->secretKey . ':');

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $encoded,
            'Content-Type'  => 'application/json',
        ])->post('https://api.xendit.co/credit_card_charges', [
            'token_id'    => $payload['token_id'],
            'authentication_id' => $payload['authentication_id'],
            'capture'     => true,
            'descriptor'  => 'subscription',
            'currency'    => 'PHP',
            'external_id' =>  $reference,
            'amount' => $subscription['total_amount'],
            'payer_email' => $user->email,
            'payment_methods' => ['GCASH'],
            'metadata' => [
                'type' => $subscription['type'],
                'plan' => $subscription['plan'],
                'user' => $subscription['user'],
                'branch' => $subscription['branch'],
                'billing_interval' => $subscription['billing_interval'],
                'total_amount' => $subscription['total_amount'],
                'endDate' => $subscription['endDate'],
            ]
        ]);

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => $response->json('message') ?? 'Charge failed.',
                'error'   => $response->json(),
            ], $response->status());
        }
        $charge = $response->json();

        $cardPayment = [
            'metadata' => $charge['metadata'] ?? [],
            'external_id' => $charge['external_id'] ?? null,
            'xendit_invoice_id' => $charge['id'] ?? null,
        ];
        return $this->subscriptionService->newSubscriber($cardPayment);
    }
}
