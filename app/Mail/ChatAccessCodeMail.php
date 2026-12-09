<?php

namespace App\Mail;

use App\Models\ChatEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class ChatAccessCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $chatEmail;

    public function __construct(ChatEmail $chatEmail)
    {
        $this->chatEmail = $chatEmail;
    }

    public function build()
    {
        return $this
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Your Handy Games support chat access')
            ->with([
                'chatAccessUrl' => URL::temporarySignedRoute(
                    'chat.access',
                    now()->addDays(7),
                    ['chatEmail' => $this->chatEmail->getKey()]
                ),
            ])
            ->view('mails.chat_access_code')
            ->text('mails.chat_access_code_text');
    }
}
