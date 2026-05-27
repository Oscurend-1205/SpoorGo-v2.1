<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        \App\Models\User::create([
            'Username' => 'admin',
            'Full_Name' => 'Admin SpoorGo',
            'Email' => 'operatorspoorgo88@spoorgo.com',
            'PASSWORD' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
            'Is_Active' => true,
        ]);

        \App\Models\User::create([
            'Username' => 'pelanggan',
            'Full_Name' => 'Pelanggan SpoorGo',
            'Email' => 'pelanggan@spoorgo.com',
            'PASSWORD' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'customer',
            'Is_Active' => true,
        ]);

        $this->call([
            StationSeeder::class,
        ]);

        // Seed settings
        \Illuminate\Support\Facades\DB::table('settings')->insert([
            'key' => 'face_verification_active',
            'value' => '0',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
