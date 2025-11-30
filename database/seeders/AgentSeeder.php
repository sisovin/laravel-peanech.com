<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agentUser = \App\Models\User::where('email', 'agent@peanech.com')->first();

        \App\Models\Agent::create([
            'user_id' => $agentUser->id,
            'agency_name' => 'Peanech Realty',
            'phone' => '+855 12 345 678',
            'license_number' => 'AGENT001',
        ]);
    }
}
