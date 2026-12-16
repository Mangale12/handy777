<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetChatMessages extends Command
{
    /**
     * Chat-only tables. The main users table is intentionally not included.
     *
     * @var string[]
     */
    private const CHAT_TABLES = [
        'chat_messages',
        'chat_sessions',
        'chat_push_subscriptions',
    ];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'chat:reset-messages
                            {--force : Skip the confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset all chat-related tables except users';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $tables = [];

        foreach (self::CHAT_TABLES as $table) {
            if (Schema::hasTable($table)) {
                $tables[$table] = DB::table($table)->count();
            }
        }

        if (empty($tables)) {
            $this->error('No chat-related tables were found.');

            return 1;
        }

        $totalRecords = array_sum($tables);

        if (!$this->option('force') && !$this->confirm(
            "This will permanently delete {$totalRecords} record(s) from the chat tables. Continue?"
        )) {
            $this->info('Operation cancelled.');

            return 0;
        }

        foreach (array_keys($tables) as $table) {
            DB::table($table)->truncate();
        }

        $this->info("Reset {$totalRecords} record(s) from the chat-related tables.");
        $this->line('The users table was not changed.');

        return 0;
    }
}
