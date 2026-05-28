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
                
            ],
            [
                'name' => 'Baskonia Stars ',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'senior',
                
            ],
            [
                'name' => 'San Miguel Riders ',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'sub-21',
                
            ],
            [
                'name' => 'Lagun Aro Eagles ',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'senior',
                
            ],
            [
                'name' => 'Donostia Lions ',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'sub-21',
                
            ],
            [
                'name' => 'Irun Thunder ',
                'country' => 'Spain',
                'sport' => 'basketball',
                'category' => 'senior',
                
            ],
            [
                'name' => 'Athletic Legends ',
                'country' => 'Spain',
                'sport' => 'football',
                'category' => 'senior ',
                
            ],
            [
                'name' => 'Real Sociedad Youth ',
                'country' => 'Spain',
                'sport' => 'football',
                'category' => 'sub-21',
                
            ],
        ]);
    }
}
