<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class InsertSchedulerLog extends Command
{
    protected $signature = 'scheduler:insert-save';
    protected $description = 'Insert a log record into database every 2 minutes';

    public function handle()

    {
        DB::table('scheduler_logs')->insert([
            'message' => 'Scheduler ran at ' . now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->info('Record inserted at ' . now());
    }
}
