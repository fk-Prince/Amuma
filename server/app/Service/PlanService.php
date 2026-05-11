<?php

namespace App\Service;

use App\Repository\PlanRepository;
use App\Http\Resources\PlanResource;
use App\Models\User;

class PlanService
{
    private PlanRepository $planRepository;

    public function __construct(PlanRepository $planRepository)
    {
        $this->planRepository = $planRepository;
    }

    public function createPlan(User $actor, array $payload)
    {
        if (! $actor->hasRole('superadmin')) {
            $payload['company_id'] = $actor->company_id;
        }

        $model = $this->planRepository->create($payload);
        return new PlanResource($model);
    }
}
