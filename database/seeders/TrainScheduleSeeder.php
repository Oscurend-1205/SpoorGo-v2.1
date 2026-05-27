<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TrainScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing schedules to avoid duplicates (optional, based on preference)
        // DB::table('schedules')->truncate(); 

        $intercityTrains = [
            ['AK-01', 'Argo Bromo Anggrek', 'Intercity', 'Jakarta', 'Surabaya Pasarturi', 600000],
            ['AK-02', 'Argo Lawu', 'Intercity', 'Jakarta', 'Solo Balapan', 550000],
            ['AK-03', 'Argo Dwipangga', 'Intercity', 'Jakarta', 'Solo Balapan', 550000],
            ['AK-04', 'Argo Sindoro', 'Intercity', 'Jakarta', 'Semarang Tawang', 450000],
            ['AK-05', 'Argo Muria', 'Intercity', 'Jakarta', 'Semarang Tawang', 450000],
            ['AK-06', 'Argo Wilis', 'Intercity', 'Bandung', 'Surabaya Gubeng', 650000],
            ['AK-07', 'Argo Semeru', 'Intercity', 'Jakarta', 'Surabaya Gubeng', 620000],
            ['AK-08', 'Argo Parahyangan', 'Intercity', 'Jakarta', 'Bandung', 150000],
            ['AK-09', 'Gajayana', 'Intercity', 'Jakarta', 'Malang', 700000],
            ['AK-10', 'Bima', 'Intercity', 'Jakarta', 'Surabaya Gubeng', 680000],
            ['AK-11', 'Turangga', 'Intercity', 'Bandung', 'Surabaya Gubeng', 630000],
            ['AK-12', 'Taksaka', 'Intercity', 'Jakarta', 'Yogyakarta', 500000],
            ['AK-13', 'Sembrani', 'Intercity', 'Jakarta', 'Surabaya Pasarturi', 610000],
            ['AK-14', 'Purwojaya', 'Intercity', 'Jakarta', 'Cilacap', 350000],
            ['AK-15', 'Lodaya', 'Intercity', 'Bandung', 'Solo Balapan', 250000],
            ['AK-16', 'Sancaka', 'Intercity', 'Yogyakarta', 'Surabaya Gubeng', 200000],
            ['AK-17', 'Gumarang', 'Intercity', 'Jakarta', 'Surabaya Pasarturi', 400000],
            ['AK-18', 'Senja Utama YK', 'Intercity', 'Jakarta', 'Yogyakarta', 300000],
            ['AK-19', 'Mataram', 'Intercity', 'Jakarta', 'Solo Balapan', 320000],
            ['AK-20', 'Bogowonto', 'Intercity', 'Jakarta', 'Lempuyangan', 280000],
            ['AK-21', 'Singasari', 'Intercity', 'Jakarta', 'Blitar', 350000],
            ['AK-22', 'Brantas', 'Intercity', 'Jakarta', 'Blitar', 240000],
            ['AK-23', 'Dharmawangsa', 'Intercity', 'Jakarta', 'Surabaya Pasarturi', 230000],
            ['AK-24', 'Jayakarta', 'Intercity', 'Jakarta', 'Surabaya Gubeng', 260000],
            ['AK-25', 'Kertajaya', 'Intercity', 'Jakarta', 'Surabaya Pasarturi', 210000],
            ['AK-26', 'Matarmaja', 'Intercity', 'Jakarta', 'Malang', 220000],
            ['AK-27', 'Bengawan', 'Intercity', 'Jakarta', 'Purwosari', 74000],
            ['AK-28', 'Progo', 'Intercity', 'Jakarta', 'Lempuyangan', 180000],
            ['AK-29', 'Pasundan', 'Intercity', 'Bandung', 'Surabaya Gubeng', 190000],
            ['AK-30', 'Kahuripan', 'Intercity', 'Bandung', 'Blitar', 84000],
            ['AK-31', 'Sri Tanjung', 'Intercity', 'Yogyakarta', 'Banyuwangi', 94000],
            ['AK-32', 'Logawa', 'Intercity', 'Purwokerto', 'Jember', 170000],
            ['AK-33', 'Harina', 'Intercity', 'Bandung', 'Surabaya Pasarturi', 380000],
            ['AK-34', 'Malabar', 'Intercity', 'Bandung', 'Malang', 420000],
        ];

        $localTrains = [
            ['LK-01', 'Commuter Line Bogor', 'Local', 'Jakarta Kota', 'Bogor', 6000],
            ['LK-02', 'Commuter Line Bekasi', 'Local', 'Jakarta', 'Cikarang', 5000],
            ['LK-03', 'Commuter Line Rangkas', 'Local', 'Tanah Abang', 'Rangkasbitung', 8000],
            ['LK-04', 'CL Bandung Raya', 'Local', 'Padalarang', 'Cicalengka', 5000],
            ['LK-05', 'CL Garut', 'Local', 'Purwakarta', 'Garut', 10000],
            ['LK-06', 'Pangrango', 'Local', 'Bogor', 'Sukabumi', 45000],
            ['LK-07', 'Siliwangi', 'Local', 'Sukabumi', 'Cipatat', 5000],
            ['LK-08', 'Kaligung', 'Local', 'Semarang', 'Tegal', 60000],
            ['LK-09', 'Kamandaka', 'Local', 'Semarang', 'Purwokerto', 70000],
            ['LK-10', 'Joglosemarkerto', 'Local', 'Solo Balapan', 'Semarang Tawang', 80000], // Simplified route
            ['LK-11', 'Blora Jaya', 'Local', 'Semarang', 'Cepu', 60000],
            ['LK-12', 'CL Yogyakarta', 'Local', 'Yogyakarta', 'Solo Balapan', 8000],
            ['LK-13', 'CL Dhoho', 'Local', 'Surabaya Kota', 'Blitar', 15000],
            ['LK-14', 'CL Penataran', 'Local', 'Surabaya Kota', 'Blitar', 15000],
            ['LK-15', 'CL Tumapel', 'Local', 'Surabaya Gubeng', 'Malang', 10000],
            ['LK-16', 'CL Jenggala', 'Local', 'Sidoarjo', 'Mojokerto', 5000],
            ['LK-17', 'CL Blorasura', 'Local', 'Semarang', 'Surabaya Pasarturi', 75000],
            ['LK-18', 'Pandanwangi', 'Local', 'Jember', 'Ketapang', 8000],
        ];

        $allTrains = array_merge($intercityTrains, $localTrains);

        foreach ($allTrains as $train) {
            // Generate random timings
            $startHour = rand(5, 20);
            $startMin = rand(0, 59);
            
            $durationHours = ($train[2] == 'Intercity') ? rand(3, 12) : rand(1, 4);
            
            $depTime = Carbon::createFromTime($startHour, $startMin);
            $arrTime = (clone $depTime)->addHours($durationHours)->addMinutes(rand(0, 59));

            // Generate Reverse Route as well? 
            // For now just one way as per request list.

            DB::table('schedules')->insert([
                'Train_Number'      => $train[0],
                'train_name'        => $train[1],
                'train_type'        => $train[2],
                'Departure_Station' => $train[3],
                'Arrival_Station'   => $train[4],
                'Departure_Time'    => $depTime->format('H:i:s'),
                'Arrival_Time'      => $arrTime->format('H:i:s'),
                'Price_Per_Seat'    => $train[5],
                'Total_Seats'       => 100,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }
}
