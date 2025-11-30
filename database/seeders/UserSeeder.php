<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@peanech.com',
            'role' => 'admin',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Agent User',
            'email' => 'agent@peanech.com',
            'role' => 'agent',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@peanech.com',
            'role' => 'user',
        ]);
    }
}
