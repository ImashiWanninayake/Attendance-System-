<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewAccountMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $passwordPlain;

    public function __construct($user, $passwordPlain)
    {
        $this->user = $user;
        $this->passwordPlain = $passwordPlain;
    }

    public function build()
    {
        return $this
            ->subject('Your Mizuho Art Academy Account Details')
            ->markdown('emails.new_account');
    }
}
