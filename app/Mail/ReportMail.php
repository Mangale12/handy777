<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReportMail extends Mailable {
    use Queueable, SerializesModels;
    public $details;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details) {
        $this->details = $details;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build() {
        $details = json_decode($this->details, true);
        $subject = '24 hour report';
        return $this->from(config('mail.from.address'), config('mail.from.name', 'AB Gaming'))
                    ->subject($subject)
                    ->markdown('mails.report')
                    ->with([
                        'details' => (!empty($details) ? $details : '') 
                           ]);
    }
}
