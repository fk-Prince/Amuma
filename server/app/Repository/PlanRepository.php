<?php

namespace App\Repository;

use App\Models\Plan;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PlanRepository
{

    public function create(array $payload)
    {
        return Plan::create($payload);
    }

    public function findByField(string $field, string $uuid)
    {
        return Plan::where($field, $uuid)->first();
    }
}
