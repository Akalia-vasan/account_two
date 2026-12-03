<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PettyCashApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;

    // Pass dynamic data to the email via the constructor
    public function __construct($mailData)
    {
        $this->mailData = $mailData;
    }


    public function build()
    {
        return $this->view('email.petty_cash_approved', ['mailData' => $this->mailData]); // Replace with your actual view
    }
}
