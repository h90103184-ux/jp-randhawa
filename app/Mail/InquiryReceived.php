<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class InquiryReceived extends Mailable
{
    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->inquiry->email, $this->inquiry->name)],
            subject: 'Website enquiry from '.$this->inquiry->name
                .($this->inquiry->property ? ' about '.$this->inquiry->property->title : ''),
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.inquiry');
    }
}
