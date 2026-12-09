<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

use Carbon\Carbon;
class VerifyAccount extends Mailable
{
    use Queueable, SerializesModels;

    public $otp, $verifyUrl,$expiresAt;

    public function __construct(int $otp , string $email,Carbon $expiresAt)
    {
        $this->otp = $otp;

        $this->verifyUrl = Route('email.verify',$email);
        $this->expiresAt=$expiresAt;
    }


    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Verify Account',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.otp',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
