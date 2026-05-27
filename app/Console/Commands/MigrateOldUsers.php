<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class MigrateOldUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-old-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate users from database/db-old.sqlite to the main database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $oldDbPath = base_path('database/db-old.sqlite');

        if (!file_exists($oldDbPath)) {
            $this->error("Old database not found at: $oldDbPath");
            return 1;
        }

        $this->info("Connecting to old database...");

        // Config dynamic connection for SQLite file
        config(['database.connections.sqlite_old' => [
            'driver'   => 'sqlite',
            'database' => $oldDbPath,
            'prefix'   => '',
        ]]);

        try {
            $oldUsers = DB::connection('sqlite_old')->table('users')->get();
            $this->info("Found " . $oldUsers->count() . " users in old database.");

            $bar = $this->output->createProgressBar($oldUsers->count());
            $bar->start();

            foreach ($oldUsers as $oldUser) {
                // Accessed via stdClass
                $email = $oldUser->Email ?? null;
                $fullName = $oldUser->Full_Name ?? 'Unknown';
                // Use default password if null, or grab it if exists
                $password = $oldUser->PASSWORD ?? Hash::make('123456');

                if (!$email) {
                    $this->warn("Skipping a user - No Email found.");
                    continue;
                }

                $existingUser = User::where('Email', $email)->first();

                if (!$existingUser) {
                    User::create([
                        'Full_Name' => $fullName,
                        'Email'     => $email,
                        'PASSWORD'  => $password,
                    ]);
                }
                
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
            $this->info("Migration completed successfully.");

        } catch (\Exception $e) {
            $this->error("Error during migration: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
