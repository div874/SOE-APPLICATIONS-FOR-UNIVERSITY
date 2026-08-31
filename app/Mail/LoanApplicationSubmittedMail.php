<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LoanApplicationSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $applicationData;

    public function __construct($applicationData)
    {
        $this->applicationData = $applicationData;
    }

    public function build()
{
    return $this->view('emails.loan_application_submitted')
                ->subject('Your Loan Application Has Been Submitted')
                ->with(['applicationData' => $this->applicationData]);
}
}
