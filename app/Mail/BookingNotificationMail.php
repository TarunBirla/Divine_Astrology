<?php

namespace App\Mail;

use App\Models\ConsultationSlot;
use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Enquiry $booking,
        public readonly ?ConsultationSlot $slot = null,
        public readonly bool $isAdminCopy = false,
    ) {
    }

    public function envelope(): Envelope
    {
        $prefix = $this->isAdminCopy ? '[New Consultation Booking]' : 'Consultation Request Confirmed';

        return new Envelope(
            subject: "{$prefix} — Crystal ऊर्जा ({$this->booking->name})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-notification',
        );
    }
}
