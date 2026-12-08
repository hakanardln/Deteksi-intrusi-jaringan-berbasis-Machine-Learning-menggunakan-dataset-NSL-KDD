<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed default SOC team accounts with distinct RBAC roles.
     */
    public function run(): void
    {
        // 1. SOC Analyst (existing ID 1 preserved so all relational links stay intact)
        User::updateOrCreate(
            ['email' => 'analyst@soc.local'],
            [
                'name' => 'Handal Karis Arbi',
                'password' => Hash::make('password123'),
                'role' => 'soc_analyst',
            ]
        );

        // 2. Lead SOC / Administrator (Full privileges: threshold config & alert log governance)
        User::updateOrCreate(
            ['email' => 'admin@soc.local'],
            [
                'name' => 'Lead SOC Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );
    }
}
