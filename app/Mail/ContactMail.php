<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function build()
    {
        return $this->from($this->details['email'], $this->details['name'])  // l'email et le nom de l'utilisateur comme expéditeur
                    ->to('info.cardiologie@gmail.com') 
                    ->subject('New Contact Us Message')
                    ->view('Admin.contactemail')
                    ->with('details', $this->details);
    }
}
