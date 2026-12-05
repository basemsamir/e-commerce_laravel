<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Customer extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The submitted contact form data.
     *
     * @var array
     */
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // Send from the site's own address (MAIL_FROM_ADDRESS); mail servers reject
        // or flag messages "from" a visitor's domain. Replies go to the visitor.
        return new Envelope(
            replyTo: [new Address($this->data['Email'], $this->data['Name'])],
            subject: 'Contact form: '.$this->data['Subject'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.message',
        );
    }
}
