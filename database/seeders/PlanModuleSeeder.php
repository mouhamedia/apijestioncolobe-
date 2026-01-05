<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanModuleSeeder extends Seeder
{
    public function run(): void
    {
        $starter = Plan::where('name', 'Starter')->first();
        $pro = Plan::where('name', 'Pro')->first();
        $premium = Plan::where('name', 'Premium')->first();

        if (!$starter || !$pro || !$premium) {
            $this->command->error('❌ Plans manquants. Lance PlanSeeder avant.');
            return;
        }

        $modules = Module::pluck('id', 'name');

        // Starter
        $starter->modules()->sync([
            $modules['maintenance'] ?? null,
        ]);

        // Pro
        $pro->modules()->sync([
            $modules['maintenance'] ?? null,
            $modules['reservations'] ?? null,
            $modules['stats_advanced'] ?? null,
        ]);

        // Premium
        $premium->modules()->sync([
            $modules['maintenance'] ?? null,
            $modules['reservations'] ?? null,
            $modules['conciergerie'] ?? null,
            $modules['stats_advanced'] ?? null,
            $modules['multi_buildings'] ?? null,
        ]);
    }
}
