<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Price;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'first_name' => 'Prince',
            'last_name' => 'Sestoso',
            'address' => 'random',
            'phone_number' => '123',
            'email' => 'prince.sestoso@gmail.com',
            'password' => Hash::make('password'),
        ]);

        Price::create([
            'price' => 1500,
            'valid_from' => Carbon::now()
        ]);

        Price::create([
            'price' => 2500,
            'valid_from' => Carbon::now()
        ]);

        Price::create([
            'price' => 3500,
            'valid_from' => Carbon::now()
        ]);

        Plan::create([
            'plan_code' => 'A',
            'description' => 'Online',
            'price_id' => 1,
        ]);

        Plan::create([
            'plan_code' => 'B',
            'description' => 'Facility',
            'price_id' => 2,
        ]);

        Plan::create([
            'plan_code' => 'C',
            'description' => 'Online + Facility',
            'price_id' => 3,
        ]);
    }
}
