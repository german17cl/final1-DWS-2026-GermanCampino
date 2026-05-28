<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('teams')->insert([
            [
                'name' => 'Bilbao Basket',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'senior',
                'Oharra' => '',
            ],
            [
                'name' => 'Baskonia Stars ',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'senior',
                'Oharra' => '',
            ],
            [
                'name' => 'San Miguel Riders ',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'sub-21',
                'Oharra' => '',
            ],
            [
                'name' => 'Lagun Aro Eagles ',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'senior',
                'Oharra' => '',
            ],
            [
                'name' => 'Donostia Lions ',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'sub-21',
                'Oharra' => '',
            ],
            [
                'name' => 'Irun Thunder ',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'senior',
                'Oharra' => '',
            ],
            [
                'name' => 'Athletic Legends ',
                'country' => 'Spain',
                'sport' => 'football',
                'category' => 'senior ',
                'Oharra' => 'No toman parte en el campeonato',
            ],
            [
                'name' => 'Real Sociedad Youth ',
                'country' => 'Spain',
                'sport' => 'football',
                'category' => 'sub-21',
                'Oharra' => 'No toman parte en el campeonato',
            ],
        ]);
    }
}
