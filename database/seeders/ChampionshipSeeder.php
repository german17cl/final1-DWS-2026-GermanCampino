<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChampionshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('championships')-> insert([

            [
                'name' => 'Euskal Kopa 2025 ',
                'sport' => 'basketball ',
                'city' => 'Bilbao',
                'start_date' => '2025-01-10',
                'end_date' => '2025-03-20',

            ],

            [
                'name' => 'Liga Vasca 2025 ',
                'sport' => 'basketball ',
                'city' => 'Vitoria-Gasteiz',
                'start_date' => '2025-02-01 ',
                'end_date' => '2025-05-30',

            ],


        ]);
    }
}
