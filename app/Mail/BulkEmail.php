<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BulkEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;

    public function __construct($details)
    {
        $this->details = $details;
        // dd($details);
    }

    public function build()
    {
        // return $this->subject('Bulk Email Notification')
        //             ->view('email.bulk_email')
        //             ->with('details', $this->details);

        return $this->subject($this->details['subject'])
                    ->view('email.bulk_email')
                    ->with('details', $this->details);
    }
}
