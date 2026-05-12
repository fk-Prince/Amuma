<?php

namespace App\Http\Controllers;

use App\Http\Requests\RenewSubscriptionRequest;
use App\Http\Requests\SubscriptionRequest;
use App\Service\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    private SubscriptionService $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    public function subscription(SubscriptionRequest $request)
    {
        $payload = $request->validated();
        return $this->subscriptionService->makeSubscription($payload);
    }

    public function handleWebhook(Request $request)
    {
        return $this->subscriptionService->subscriptionWebsHook($request);
    }

    public function getSubscriptionInfo(SubscriptionRequest $request)
    {
        return response()->json($this->subscriptionService->createSubscription($request->all()));
    }

    public function renewSubscription(RenewSubscriptionRequest $request)
    {
        $payload = $request->validated();
        return $this->subscriptionService->makeRenewal($payload);
    }
}
