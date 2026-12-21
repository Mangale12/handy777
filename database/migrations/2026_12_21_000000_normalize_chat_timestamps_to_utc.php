<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Existing chat rows were written while the application timezone was
     * America/New_York. Convert those wall-clock values once; all new chat
     * writes are UTC after this migration.
     */
    public function up(): void
    {
        $legacyTimezone = env('CHAT_LEGACY_TIMEZONE', 'America/New_York');

        $this->convertTable('chat_sessions', [
            'created_at',
            'last_activity',
            'last_presence',
        ], $legacyTimezone);
        $this->convertTable('chat_messages', ['created_at'], $legacyTimezone);
        $this->convertTable('chat_emails', [
            'created_at',
            'updated_at',
            'last_chat_at',
        ], $legacyTimezone);
        $this->convertTable('admin_users', [
            'created_at',
            'updated_at',
            'last_activity',
        ], $legacyTimezone);
        $this->convertTable('chat_push_subscriptions', [
            'created_at',
            'updated_at',
        ], $legacyTimezone);
    }

    /**
     * Timestamp normalization is intentionally one-way. Reversing it would
     * also change timestamps created after this migration ran.
     */
    public function down(): void
    {
        // Do not convert UTC chat timestamps back to a local timezone.
    }

    private function convertTable(string $table, array $columns, string $legacyTimezone): void
    {
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'id')) {
            return;
        }

        $availableColumns = array_values(array_filter($columns, fn (string $column) => Schema::hasColumn($table, $column)));
        if (!$availableColumns) {
            return;
        }

        DB::table($table)
            ->select(array_merge(['id'], $availableColumns))
            ->orderBy('id')
            ->chunkById(500, function ($rows) use ($table, $availableColumns, $legacyTimezone): void {
                foreach ($rows as $row) {
                    $updates = [];

                    foreach ($availableColumns as $column) {
                        if ($row->{$column} === null || $row->{$column} === '') {
                            continue;
                        }

                        $updates[$column] = Carbon::parse((string) $row->{$column}, $legacyTimezone)
                            ->utc()
                            ->format('Y-m-d H:i:s');
                    }

                    if ($updates) {
                        DB::table($table)->where('id', $row->id)->update($updates);
                    }
                }
            });
    }
};
