<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class NewInstructorRegisteredMail extends Mailable
{
    use Queueable, SerializesModels;

    public $instructor;

    public function __construct(User $instructor)
    {
        $this->instructor = $instructor;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Instructor Registration - ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-instructor-registered',
        );
    }
}