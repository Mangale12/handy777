<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmmyClubSecondReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $customerName;
    public $telegramHandle;
    public $telegramUrl;
    public $whatsapp;
    public $whatsappUrl;
    public $websiteUrl;
    public $updateImageUrl;

    public function __construct($customerName)
    {
        $this->customerName = trim((string) $customerName) !== ''
            ? trim((string) $customerName)
            : 'Valued Customer';
        $this->telegramHandle = config('emmy_club_second_reminder.telegram_handle');
        $this->telegramUrl = config('emmy_club_second_reminder.telegram_url');
        $this->whatsapp = config('emmy_club_second_reminder.whatsapp');
        $this->whatsappUrl = config('emmy_club_second_reminder.whatsapp_url');
        $this->websiteUrl = config('emmy_club_second_reminder.website_url');
        $this->updateImageUrl = config('emmy_club_second_reminder.update_image_url');
    }

    public function build()
    {
        $mail = $this->from(config('mail.from.address'), config('mail.from.name', 'AB Gaming'))
            ->subject(config('emmy_club_second_reminder.subject'))
            ->view('mails.emmy-club-second-reminder')
            ->text('mails.emmy-club-second-reminder_text');

        $imagePath = public_path('images/emmy-club-important-update.jpg');

        if (is_file($imagePath)) {
            $mail->attach($imagePath, [
                'as' => 'ab-emmy-club-important-update.jpg',
                'mime' => 'image/jpeg',
            ]);
        }

        return $mail;
    }
}
