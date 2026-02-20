<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('players')->insert([
            [
                'first_name' => 'Lionel',
                'last_name' => 'Messi',
                'jersey_number' => 10,
                'position' => 'FW',
                'nationality' => 'Argentina',
                'date_of_birth' => '1987-06-24',
                'height_cm' => 170,
                'weight_kg' => 72,
                'team_name' => 'Inter Miami',
                'league' => 'MLS',
                'goals' => 30,
                'assists' => 12,
                'yellow_cards' => 2,
                'red_cards' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Cristiano',
                'last_name' => 'Ronaldo',
                'jersey_number' => 7,
                'position' => 'FW',
                'nationality' => 'Portugal',
                'date_of_birth' => '1985-02-05',
                'height_cm' => 187,
                'weight_kg' => 83,
                'team_name' => 'Al Nassr',
                'league' => 'Saudi Pro League',
                'goals' => 28,
                'assists' => 10,
                'yellow_cards' => 3,
                'red_cards' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}