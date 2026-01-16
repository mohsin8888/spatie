<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UsersJsonBackup extends Command
{
    // Command name
    protected $signature = 'backup:users-json';

    // Command description
    protected $description = 'Create JSON backup of users table';

    public function handle()
    {
        // Users table se data lana
        $users = DB::table('users')->get();

        // File name with date & time
        $fileName = 'backups/users_' . now()->format('Y_m_d_H_i_s') . '.json';

        // Storage me JSON file save karna
        Storage::put($fileName, $users->toJson(JSON_PRETTY_PRINT));

        $this->info('Users table JSON backup created successfully!');
        $this->info('File: storage/app/' . $fileName);
    }
}
