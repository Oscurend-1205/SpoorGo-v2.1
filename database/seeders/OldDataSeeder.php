<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class OldDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Don't truncate, we want to keep current seeded data and merge old data
        // User::truncate(); 

        $this->command->info('Fetching users from db-old.sqlite...');
        
        try {
            $oldUsers = DB::connection('old_db')->table('users')->get();
        } catch (\Exception $e) {
            $this->command->error("Could not connect to old_db: " . $e->getMessage());
            return;
        }

        $count = $oldUsers->count();
        $this->command->info("Found $count users. Syncing...");

        $bar = $this->command->getOutput()->createProgressBar($count);
        $bar->start();

        foreach ($oldUsers as $old) {
            $email = $old->Email ?? $old->email ?? null;
            if (!$email) continue;

            $rawPassword = $old->PASSWORD ?? $old->password ?? '123456';
            
            // Should we re-hash? If it looks like a hash, keep it.
            if (str_starts_with($rawPassword, '$2y$')) {
                $finalPassword = $rawPassword;
            } else {
                $finalPassword = Hash::make($rawPassword);
            }

            // Map old fields to new fields
            $username = $old->Username ?? $old->username ?? explode('@', $email)[0];
            $fullName = $old->Full_Name ?? $old->name ?? 'Unknown';
            $phone = $old->Phone ?? $old->phone ?? null;
            $role = $old->role ?? 'customer';
            $isActive = $old->Is_Active ?? true;
            $createdAt = $old->Created_At ?? $old->created_at ?? now();
            $updatedAt = $old->Updated_At ?? $old->updated_at ?? now();
            $googleId = $old->google_id ?? null;
            $avatar = $old->avatar ?? null;
            $emailVerifiedAt = $old->Email_Verified_At ?? $old->email_verified_at ?? null;
            $balance = $old->balance ?? 0;

            User::updateOrCreate(
                ['Email' => $email], // Search by Email
                [
                    'Username'          => $username,
                    'Full_Name'         => $fullName,
                    'Phone'             => $phone,
                    'PASSWORD'          => $finalPassword,
                    'role'              => $role,
                    'Is_Active'         => $isActive,
                    'google_id'         => $googleId,
                    'avatar'            => $avatar,
                    'Email_Verified_At' => $emailVerifiedAt,
                    'balance'           => $balance,
                    // Preserve timestamps
                    'Created_At'        => $createdAt,
                    'Updated_At'        => $updatedAt,
                ]
            );

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info('Users synced successfully from db-old.sqlite!');
    }
}
