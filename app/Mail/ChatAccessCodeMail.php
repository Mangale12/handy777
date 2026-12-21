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
        $unsubscribeUrl = URL::signedRoute(
            'chat.email.unsubscribe',
            ['chatEmail' => $this->chatEmail->getKey()]
        );

        return $this
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->replyTo(config('mail.from.address'), 'AB Gaming Support')
            ->subject('Your AB Gaming support chat access')
            ->withSwiftMessage(function ($message) use ($unsubscribeUrl) {
                $message->getHeaders()->addTextHeader('List-Unsubscribe', '<' . $unsubscribeUrl . '>');
            })
            ->with([
                'chatAccessUrl' => URL::temporarySignedRoute(
                    'chat.access',
                    now()->addDays(7),
                    ['chatEmail' => $this->chatEmail->getKey()]
                ),
                'unsubscribeUrl' => $unsubscribeUrl,
            ])
            ->view('mails.chat_access_code')
            ->text('mails.chat_access_code_text');
    }
}
