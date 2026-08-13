<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class InstructorApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $instructor;
    public $loginUrl;

    public function __construct(User $instructor)
    {
        $this->instructor = $instructor;
        $this->loginUrl = route('login');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Instructor Account Has Been Approved - ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.instructor-approved',
        );
    }
}