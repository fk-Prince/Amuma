<?php

namespace App\Service;

use App\Enum\BillingIntervalEnum;
use App\Repository\BranchRepository;
use App\Repository\SubscriptionRepository;
use Illuminate\Support\Str;
use App\Repository\PlanRepository;
use Carbon\Carbon;
use App\Factory\PaymentFactory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SubscriptionService
{
    private SubscriptionRepository $subscriptionRepository;
    private PlanRepository $planRepository;
    private BranchRepository $branchRepository;
    private string $secretKey;

    public function __construct(SubscriptionRepository $subscriptionRepository, BranchRepository $branchRepository, PlanRepository $planRepository)
    {
        $this->subscriptionRepository = $subscriptionRepository;
        $this->planRepository = $planRepository;
        $this->branchRepository = $branchRepository;
        $this->secretKey = env('XENDIT_SECRET_KEY');
    }

    public function makeSubscription(array $payload)
    {
        $paymentMethod = PaymentFactory::make($payload['payment_method'], $this);
        $subscription = $this->createSubscription($payload);
        return $paymentMethod->subscriptionInvoice($payload, $subscription);
    }

    public function makeRenewal(array $payload)
    {
        $paymentMethod = PaymentFactory::make($payload['payment_method'], $this);
        $subscription = $this->createRenewal($payload);
        return $paymentMethod->renewSubscriptionInvoice($payload, $subscription);
    }

    public function createSubscription(array $payload)
    {
        $user = User::first();

        $plan_code = $payload['plan_code'];

        $billing_interval = BillingIntervalEnum::tryFrom(
            $payload['billing_interval']
        );

        if (!$billing_interval) {
            throw new \Exception(__('Invalid billing interval.'));
        }

        $plan = $this->planRepository->findByField('plan_code', $plan_code);

        if (!$plan) {
            throw new \Exception(__('Plan not found.'));
        }

        $plan->load('price');

        $totalAmount = $billing_interval->totalAmount((float) $plan->price->price);
        $endDate = $billing_interval->addTo(Carbon::now())->toDateTimeString();

        return [
            'user' => $user,
            'plan' => $plan,
            'branch' => [
                'branch_name' => $payload['branch_name'],
                'branch_address' => $payload['branch_address'],
            ],
            'method' => $payload['payment_method'],
            'billing_interval' => $billing_interval,
            'total_amount' => $totalAmount,
            'endDate' => $endDate,
            'type' => 'subscription',
            'status' => true
        ];
    }

    public function newSubscriber(array $payload)
    {
        Log::info($payload);

        return DB::transaction(function () use ($payload) {

            $meta = $payload['metadata'];

            $plan = $meta['plan'];
            $billing_interval = $meta['billing_interval'];
            $user = $meta['user'];
            $endDate = $meta['endDate'];
            $branchData = $meta['branch'];

            $reference_id = $payload['external_id'];
            $xendit_invoice_id = $payload['xendit_invoice_id'];

            $branch = $this->branchRepository->create([
                'owner_user_id' => $user['user_id'],
                'branch_name' => $branchData['branch_name'],
                'branch_address' => $branchData['branch_address'],
            ]);

            if (! $plan['plan_code']) {
                return response()->json([
                    'status' => false,
                    'message' => __('Invalid Plan Type')
                ], 422);
            }

            $subscription = $this->subscriptionRepository->create([
                'plan_id' => $plan['plan_id'],
                'branch_id' => $branch['branch_id'],
                'billing_interval' => $billing_interval,
                'status' => 'active',
                'start_date' => Carbon::now(),
                'end_date' => $endDate
            ]);

            $subscription->subscription_payments()->create([
                'subscription_id' => $subscription->subscription_id,
                'xendit_invoice_id' => $xendit_invoice_id,
                'payment_reference_id' => $reference_id,
                'price_id' => $plan['price_id'],
            ]);

            return response()->json([
                'status' => true,
                'message' => __('Subscription created successfully.')
            ], 201);
        });
    }

    public function subscriptionWebsHook(object $payload)
    {
        if (
            isset($payload['status'], $payload['external_id']) &&
            ($payload['status'] === 'PAID' || $payload['status'] === 'CAPTURED')
        ) {

            $invoice = Http::withBasicAuth($this->secretKey, '')
                ->get("https://api.xendit.co/v2/invoices/{$payload['id']}")
                ->json();

            $metadata = $invoice['metadata'] ?? [];
            $type = $metadata['type'] ?? null;

            if (! $type) {
                return response()->json([
                    'message' => __('Missing metadata type')
                ], 422);
            }

            if (Str::lower($type) === 'subscription') {
                return $this->newSubscriber([
                    'xendit_invoice_id' => $payload->id,
                    'external_id' => $payload->external_id,
                    'metadata' => $metadata
                ]);
            }

            if (Str::lower($type) === 'renewal') {
                return $this->renewSubscription([
                    'xendit_invoice_id' => $payload->id,
                    'external_id' => $payload->external_id,
                    'metadata' => $metadata
                ]);
            }
        }
    }

    public function createRenewal(array $payload)
    {
        $user = User::first();

        $sub = $this->subscriptionRepository->findByUuid($payload['subscription_uuid']);

        if (!$sub) {
            throw new \Exception(__('Subscription not found.'));
        }

        $billing_interval = BillingIntervalEnum::tryFrom($payload['billing_interval']);

        if (!$billing_interval) {
            throw new \Exception(__('Invalid billing interval.'));
        }

        $plan = $this->planRepository->findByField('plan_id', $sub->plan_id);

        if (!$plan) {
            throw new \Exception(__('Plan not found.'));
        }

        $plan->load('price');

        $totalAmount = $billing_interval->totalAmount((float) $plan->price->price);

        $baseDate = Carbon::parse($sub->end_date);

        $endDate = $billing_interval->addTo($baseDate)->toDateTimeString();

        return [
            'user' => $user,
            'subscription' => $sub,
            'subscription_uuid' => $sub->subscription_uuid,
            'plan' => $plan,
            'total_amount' => $totalAmount,
            'billing_interval' => $payload['billing_interval'],
            'endDate' => $endDate,
            'type' => 'renewal',
            'status' => true,
        ];
    }

    public function renewSubscription(array $payload)
    {
        return DB::transaction(function () use ($payload) {

            $meta = $payload['metadata'];

            $plan = $meta['plan'];
            $sub = $meta['subscription'];
            $subs = $this->subscriptionRepository->findByUuid($sub['subscription_uuid']);
            $endDate = $meta['endDate'];

            $reference_id = $payload['external_id'];
            $xendit_invoice_id = $payload['xendit_invoice_id'];

            if (! $plan['plan_code']) {
                throw new \Exception(__('Invalid Plan Type'));
            }

            $subs->update([
                'end_date' => $endDate,
                'status' => 'active',
            ]);

            $subs->subscription_payments()->create([
                'subscription_id' => $subs->subscription_id,
                'xendit_invoice_id' => $xendit_invoice_id,
                'payment_reference_id' => $reference_id,
                'price_id' => $plan['price_id'],
            ]);

            return response()->json([
                'status' => true,
                'message' => __('Subscription renewed successfully.')
            ], 200);
        });
    }
}
