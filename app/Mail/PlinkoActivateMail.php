<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PlinkoActivateMail extends Mailable
{
    use SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this
            ->from(config('mail.from.address'), config('mail.from.name', 'AB Gaming'))
            ->subject('Your AB Gaming event invitation')
            ->markdown('mails.plinkoActivate')
            ->with('details1', $this->data); // Pass data to view
    }
}
