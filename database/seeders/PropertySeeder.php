<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agent = \App\Models\Agent::first();

        \App\Models\Property::create([
            'title' => 'Modern Apartment in Phnom Penh',
            'description' => 'Beautiful 2-bedroom apartment with city view.',
            'price' => 150000.00,
            'location' => 'Phnom Penh',
            'type' => 'sale',
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area' => 80.5,
            'agent_id' => $agent->user_id,
            'status' => 'active',
        ]);

        \App\Models\Property::create([
            'title' => 'Spacious Villa for Rent',
            'description' => 'Luxury villa with garden in Siem Reap.',
            'price' => 2000.00,
            'location' => 'Siem Reap',
            'type' => 'rent',
            'bedrooms' => 4,
            'bathrooms' => 3,
            'area' => 250.0,
            'agent_id' => $agent->user_id,
            'status' => 'active',
        ]);
    }
}
