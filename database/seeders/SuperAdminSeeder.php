<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::where('name', 'super_admin')->first();

        User::firstOrCreate(
            ['email' => 'superadmin@colobe.com'],
            [
                'name' => 'Super Admin',
                'phone' => '777000000',
                'password' => Hash::make('password'), // Change ça en prod !
                'role_id' => $superAdminRole->id,
                'building_id' => null,
                'apartment_id' => null,
            ]
        );
    }
}