<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReminderMail extends Mailable
{
    use Queueable, SerializesModels;
    public $reminderData;
    
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($reminderData)
    {
        $this->reminderData = $reminderData;
    }

    public function build()
    {
        return $this->subject('Reminder Notification')
                    ->view('email.reminder');
    }

   
    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
