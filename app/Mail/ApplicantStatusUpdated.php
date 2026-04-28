<?php

namespace App\Mail;

use App\Models\Applicant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicantStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public Applicant $applicant; // Pass the applicant instance

    /**
     * Create a new message instance.
     */
    public function __construct(Applicant $applicant)
    {
        $this->applicant = $applicant;

    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Applicant Status Updated',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.applicant_status_updated', // Blade view file
            with: [
                'applicant' => $this->applicant,
                'position' => $this->applicant->jobpost?->position?->role_name ?? 'the position',
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
