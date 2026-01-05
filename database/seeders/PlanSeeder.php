<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'price_monthly' => 15000,
                'price_yearly' => 162000,
                'max_buildings' => 1,
                'max_apartments' => 20,
            ],
            [
                'name' => 'Pro',
                'price_monthly' => 30000,
                'price_yearly' => 324000,
                'max_buildings' => 3,
                'max_apartments' => 50,
            ],
            [
                'name' => 'Premium',
                'price_monthly' => 50000,
                'price_yearly' => 540000,
                'max_buildings' => null,
                'max_apartments' => null,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::firstOrCreate(['name' => $plan['name']], $plan);
        }
    }
}