<?php

namespace Database\Factories;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class PlanFactory extends Factory
{
    protected $model = Plan::class;
    public function definition(): array
    {
        return [
            'plan_code' => fake()->name(),
            'price_id' => 1,
        ];
    }
}
