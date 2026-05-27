<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stations = [
            ['station_id' => 'GMR', 'station_name' => 'Gambir', 'city' => 'Jakarta Pusat', 'created_at' => now(), 'updated_at' => now()],
            ['station_id' => 'BD',  'station_name' => 'Bandung', 'city' => 'Bandung', 'created_at' => now(), 'updated_at' => now()],
            ['station_id' => 'SBI', 'station_name' => 'Surabaya Pasarturi', 'city' => 'Surabaya', 'created_at' => now(), 'updated_at' => now()],
            ['station_id' => 'YK',  'station_name' => 'Yogyakarta', 'city' => 'Yogyakarta', 'created_at' => now(), 'updated_at' => now()],
            ['station_id' => 'ML',  'station_name' => 'Malang', 'city' => 'Malang', 'created_at' => now(), 'updated_at' => now()],
        ];

        \Illuminate\Support\Facades\DB::table('stations')->insert($stations);
    }
}
