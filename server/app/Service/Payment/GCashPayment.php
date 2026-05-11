<?php

namespace App\Service\Payment;

use App\Interface\IPaymentMethod;
use App\Models\User;
use App\Service\SubscriptionService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GCashPayment implements IPaymentMethod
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
        $subscription = $this->subscriptionService->createSubscription($payload);
        // $user = Auth::user();
        Log::info('GCASH');
        $user = User::first();
        $reference = (string) Str::uuid();
        $response = Http::withBasicAuth($this->secretKey, '')
            ->post('https://api.xendit.co/v2/invoices', [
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
        return response()->json($response->json());
    }
}
