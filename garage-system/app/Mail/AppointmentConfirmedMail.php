<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use App\Models\Appointment;

class AppointmentConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;


    // ADD HERE
    public $appointment;


    // ADD HERE
    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }


    // ADD HERE
    public function build()
    {
        return $this
            ->subject('Appointment Confirmed - Merit Motronic')
            ->view('emails.appointment_confirmed');
    }


    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Appointment Confirmed - Merit Motronic',
        );
    }


    public function content(): Content
    {
        return new Content(
            view: 'emails.appointment_confirmed',
        );
    }


    public function attachments(): array
    {
        return [];
    }
}