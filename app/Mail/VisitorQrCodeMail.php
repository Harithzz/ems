<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VisitorQrCodeMail extends Mailable
{
    use Queueable, SerializesModels;
    public $visitor;
    public $qrCodeBase64;

    /**
     * Create a new message instance.
     */
    public function __construct($visitor, $qrCodeBase64)
    {
        $this->visitor = $visitor;
        $this->qrCodeBase64 = $qrCodeBase64;
    }

    public function build()
    {
        return $this->markdown('emails.visitor.qr')
        ->subject('QR Code for Event Check-in')
        ->with([
            'visitor' => $this->visitor,
            'qrCodeBase64' => $this->qrCodeBase64,
            'checkinUrl' => route('visitor.checkin', ['token' => $this->visitor->token]),
        ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Visitor Qr Code Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.visitor.qr',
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
