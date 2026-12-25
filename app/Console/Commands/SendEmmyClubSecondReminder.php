<?php

namespace App\Console\Commands;

use App\Mail\EmmyClubSecondReminderMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendEmmyClubSecondReminder extends Command
{
    protected $signature = 'mail:send-emmy-second-reminder
                            {--dry-run : List the selected recipients without sending email}
                            {--test-email= : Send one test email to this address instead of the player list}
                            {--limit= : Send only the first N player emails}
                            {--force : Confirm sending to the player list}';

    protected $description = 'Send the AB/Emmy Club second-reminder email with the update image';

    public function handle()
    {
        $testEmail = trim((string) $this->option('test-email'));
        $limit = $this->option('limit');

        if ($testEmail !== '' && !filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {
            $this->error("Invalid --test-email value: {$testEmail}");
            return Command::FAILURE;
        }

        if ($limit !== null && (!ctype_digit((string) $limit) || (int) $limit < 1)) {
            $this->error('--limit must be a positive integer.');
            return Command::FAILURE;
        }

        if ($testEmail !== '') {
            $players = [[
                'name' => 'Test Customer',
                'email' => $testEmail,
            ]];
        } else {
            $players = $this->uniquePlayers(config('emmy_club_second_reminder.players', []));

            if (!$this->option('dry-run') && !$this->option('force')) {
                $this->warn('No email was sent. Use --dry-run to inspect the list or --force to send it.');
                return Command::SUCCESS;
            }
        }

        if ($limit !== null) {
            $players = array_slice($players, 0, (int) $limit);
        }

        if (empty($players)) {
            $this->warn('No recipients found.');
            return Command::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->table(['#', 'Name', 'Email'], array_map(
                static function ($player, $index) {
                    return [$index + 1, $player['name'], $player['email']];
                },
                $players,
                array_keys($players)
            ));
            $this->info(count($players) . ' recipient(s) selected. No email was sent.');
            return Command::SUCCESS;
        }

        $failed = 0;

        foreach ($players as $player) {
            try {
                Mail::to($player['email'])->send(new EmmyClubSecondReminderMail($player['name']));
                Log::info('Emmy Club second reminder sent', [
                    'name' => $player['name'],
                    'email' => $player['email'],
                ]);
                $this->info("Sent: {$player['email']}");
            } catch (\Throwable $exception) {
                $failed++;
                Log::error('Emmy Club second reminder failed', [
                    'name' => $player['name'],
                    'email' => $player['email'],
                    'error' => $exception->getMessage(),
                ]);
                $this->error("Failed: {$player['email']}");
            }

            usleep(500000);
        }

        $sent = count($players) - $failed;
        $this->info("Finished. Sent: {$sent}; Failed: {$failed}.");

        return $failed === 0 ? Command::SUCCESS : Command::FAILURE;
    }

    private function uniquePlayers(array $players): array
    {
        $unique = [];

        foreach ($players as $player) {
            $email = strtolower(trim($player['email'] ?? ''));

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            if (!isset($unique[$email])) {
                $unique[$email] = [
                    'name' => trim((string) ($player['name'] ?? 'Valued Customer')),
                    'email' => trim($player['email']),
                ];
            }
        }

        return array_values($unique);
    }
}
