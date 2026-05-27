<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $intercity = [
            ['AK-01', 'Argo Bromo Anggrek', 'Intercity', 'Eks/Luxury', 'Jakarta - Surabaya Pasarturi', 'Utara'],
            ['AK-02', 'Argo Lawu', 'Intercity', 'Eks/Luxury', 'Jakarta - Solo Balapan', 'Selatan'],
            ['AK-03', 'Argo Dwipangga', 'Intercity', 'Eks/Luxury', 'Jakarta - Solo Balapan', 'Selatan'],
            ['AK-04', 'Argo Sindoro', 'Intercity', 'Eks', 'Jakarta - Semarang Tawang', 'Utara'],
            ['AK-05', 'Argo Muria', 'Intercity', 'Eks', 'Jakarta - Semarang Tawang', 'Utara'],
            ['AK-06', 'Argo Wilis', 'Intercity', 'Eks', 'Bandung - Surabaya Gubeng', 'Selatan'],
            ['AK-07', 'Argo Semeru', 'Intercity', 'Eks', 'Jakarta - Surabaya Gubeng', 'Tengah/Selatan'],
            ['AK-08', 'Argo Parahyangan', 'Intercity', 'Eks/Eko Premium', 'Jakarta - Bandung', 'Barat'],
            ['AK-09', 'Gajayana', 'Intercity', 'Eks/Luxury', 'Jakarta - Malang', 'Selatan'],
            ['AK-10', 'Bima', 'Intercity', 'Eks/Compartment', 'Jakarta - Surabaya Gubeng', 'Selatan'],
            ['AK-11', 'Turangga', 'Intercity', 'Eks', 'Bandung - Surabaya Gubeng', 'Selatan'],
            ['AK-12', 'Taksaka', 'Intercity', 'Eks/Luxury', 'Jakarta - Yogyakarta', 'Selatan'],
            ['AK-13', 'Sembrani', 'Intercity', 'Eks/Luxury', 'Jakarta - Surabaya Pasarturi', 'Utara'],
            ['AK-14', 'Purwojaya', 'Intercity', 'Eks', 'Jakarta - Cilacap', 'Selatan'],
            ['AK-15', 'Lodaya', 'Intercity', 'Eks/Eko Premium', 'Bandung - Solo Balapan', 'Selatan'],
            ['AK-16', 'Sancaka', 'Intercity', 'Eks/Eko Premium', 'Yogyakarta - Surabaya Gubeng', 'Timur'],
            ['AK-17', 'Gumarang', 'Intercity', 'Eks/Bisnis/Eko', 'Jakarta - Surabaya Pasarturi', 'Utara'],
            ['AK-18', 'Senja/Fajar Utama YK', 'Intercity', 'Eks/Eko Premium', 'Jakarta - Yogyakarta', 'Selatan'],
            ['AK-19', 'Mataram', 'Intercity', 'Eks/Eko Premium', 'Jakarta - Solo Balapan', 'Selatan'],
            ['AK-20', 'Bogowonto', 'Intercity', 'Eks/Eko Premium', 'Jakarta - Lempuyangan', 'Selatan'],
            ['AK-21', 'Singasari', 'Intercity', 'Eks/Ekonomi', 'Jakarta - Blitar', 'Selatan'],
            ['AK-22', 'Brantas', 'Intercity', 'Eks/Ekonomi', 'Jakarta - Blitar (v. Smg)', 'Utara-Tengah'],
            ['AK-23', 'Dharmawangsa', 'Intercity', 'Eks/Ekonomi', 'Jakarta - Surabaya Pasarturi', 'Utara'],
            ['AK-24', 'Jayakarta', 'Intercity', 'Ekonomi Premium', 'Jakarta - Surabaya Gubeng', 'Selatan'],
            ['AK-25', 'Kertajaya', 'Intercity', 'Ekonomi', 'Jakarta - Surabaya Pasarturi', 'Utara'],
            ['AK-26', 'Matarmaja', 'Intercity', 'Ekonomi', 'Jakarta - Malang', 'Utara'],
            ['AK-27', 'Bengawan', 'Intercity', 'Ekonomi (PSO)', 'Jakarta - Purwosari', 'Selatan'],
            ['AK-28', 'Progo', 'Intercity', 'Ekonomi', 'Jakarta - Lempuyangan', 'Selatan'],
            ['AK-29', 'Pasundan', 'Intercity', 'Ekonomi', 'Bandung - Surabaya Gubeng', 'Selatan'],
            ['AK-30', 'Kahuripan', 'Intercity', 'Ekonomi (PSO)', 'Bandung - Blitar', 'Selatan'],
            ['AK-31', 'Sri Tanjung', 'Intercity', 'Ekonomi (PSO)', 'Yogyakarta - Banyuwangi', 'Selatan-Timur'],
            ['AK-32', 'Logawa', 'Intercity', 'Bisnis/Ekonomi', 'Purwokerto - Jember', 'Tengah-Timur'],
            ['AK-33', 'Harina', 'Intercity', 'Eks/Ekonomi', 'Bandung - Surabaya Pasarturi', 'Utara'],
            ['AK-34', 'Malabar', 'Intercity', 'Eks/Ekonomi', 'Bandung - Malang', 'Selatan'],
        ];

        $local = [
            ['LK-01', 'Commuter Line Bogor', 'Local', 'KRL', 'Jakarta Kota - Bogor', 'Jabodetabek'],
            ['LK-02', 'Commuter Line Bekasi', 'Local', 'KRL', 'Jakarta - Cikarang', 'Jabodetabek'],
            ['LK-03', 'Commuter Line Rangkas', 'Local', 'KRL', 'Tanah Abang - Rangkasbitung', 'Jabodetabek'],
            ['LK-04', 'CL Bandung Raya', 'Local', 'Lokal', 'Padalarang - Cicalengka', 'Jawa Barat'],
            ['LK-05', 'CL Garut', 'Local', 'Lokal', 'Purwakarta - Garut', 'Jawa Barat'],
            ['LK-06', 'Pangrango', 'Local', 'Lokal', 'Bogor - Sukabumi', 'Jawa Barat'],
            ['LK-07', 'Siliwangi', 'Local', 'Lokal', 'Sukabumi - Cipatat', 'Jawa Barat'],
            ['LK-08', 'Kaligung', 'Local', 'Aglomerasi', 'Semarang - Tegal - Brebes', 'Jawa Tengah'],
            ['LK-09', 'Kamandaka', 'Local', 'Aglomerasi', 'Semarang - Purwokerto - Cilacap', 'Jawa Tengah'],
            ['LK-10', 'Joglosemarkerto', 'Local', 'Aglomerasi', 'Loop Jateng (Solo-Smg-Pwt-Yk)', 'Jawa Tengah/DIY'],
            ['LK-11', 'Blora Jaya', 'Local', 'Lokal', 'Semarang - Cepu', 'Jawa Tengah'],
            ['LK-12', 'CL Yogyakarta', 'Local', 'KRL', 'Yogyakarta - Solo - Palur', 'DIY/Jateng'],
            ['LK-13', 'CL Dhoho', 'Local', 'Lokal', 'Surabaya - Blitar (v. Kts)', 'Jawa Timur'],
            ['LK-14', 'CL Penataran', 'Local', 'Lokal', 'Surabaya - Blitar (v. Mlg)', 'Jawa Timur'],
            ['LK-15', 'CL Tumapel', 'Local', 'Lokal', 'Surabaya - Malang', 'Jawa Timur'],
            ['LK-16', 'CL Jenggala', 'Local', 'Lokal', 'Sidoarjo - Mojokerto', 'Jawa Timur'],
            ['LK-17', 'CL Blorasura', 'Local', 'Lokal/Aglom', 'Semarang - Surabaya Pasarturi', 'Jateng/Jatim'],
            ['LK-18', 'Pandanwangi', 'Local', 'Lokal', 'Jember - Ketapang', 'Jawa Timur'],
        ];

        $all = array_merge($intercity, $local);

        foreach ($all as $train) {
            DB::table('trains')->upsert([
                'code' => $train[0],
                'name' => $train[1],
                'type' => $train[2],
                'class_service' => $train[3],
                'route_text' => $train[4],
                'operational_area' => $train[5],
                'created_at' => now(),
                'updated_at' => now(),
            ], ['code']);
        }
    }
}
