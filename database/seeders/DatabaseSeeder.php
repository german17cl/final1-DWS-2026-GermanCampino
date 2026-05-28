<?php

namespace Database\Seeders;



use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            ChampionshipSeeder::class,
            TeamSeeder::class,
        ]);

        DB::table('championship_team')->insert([
            [
                'championship' => 'Euskal Kopa 2025 ',
                'team' => 'Bilbao Basket ',
                'points' => '18',
                'Oharra' => '',
            ],
            [
                'championship' => 'Euskal Kopa 2025 ',
                'team' => 'Baskonia Stars ',
                'points' => '24',
                'Oharra' => 'En 2 campeonatos',
            ],
            [
                'championship' => 'Euskal Kopa 2025 ',
                'team' => 'San Miguel Riders ',
                'points' => '12',
                'Oharra' => '',
            ],
            [
                'championship' => 'Euskal Kopa 2025 ',
                'team' => 'Donostia Lions ',
                'points' => '9',
                'Oharra' => 'En 2 campeonatos',
            ],
            [
                'championship' => 'Liga Vasca 2025 ',
                'team' => 'Baskonia Stars ',
                'points' => '30',
                'Oharra' => 'En 2 campeonatos',
            ],
            [
                'championship' => 'Liga Vasca 2025 ',
                'team' => 'Lagun Aro Eagles ',
                'points' => '21',
                'Oharra' => '',
            ],
            [
                'championship' => 'Liga Vasca 2025 ',
                'team' => 'Donostia Lions ',
                'points' => '15',
                'Oharra' => 'En 2 campeonatos',
            ],
            [
                'championship' => 'Liga Vasca 2025 ',
                'team' => 'Irun Thunder',
                'points' => '27',
                'Oharra' => '',
            ],

        ]);



    }
}
