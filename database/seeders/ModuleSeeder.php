<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'maintenance' => 'Gestion des incidents et maintenance',
            'reservations' => 'Réservation des espaces communs',
            'conciergerie' => 'Services conciergerie (ménage, transport, etc.)',
            'stats_advanced' => 'Statistiques avancées et reporting',
            'multi_buildings' => 'Gestion multi-immeubles',
        ];

        foreach ($modules as $name => $description) {
            Module::firstOrCreate(['name' => $name], ['description' => $description]);
        }
    }
}