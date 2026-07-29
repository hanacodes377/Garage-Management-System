<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\Appointment;
use Illuminate\Queue\SerializesModels;

class AppointmentCancelledMail extends Mailable
{
    use Queueable, SerializesModels;

    public $appointment;


    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }


    public function build()
    {
        return $this
            ->subject('Appointment Cancelled - Merit Motronic')
            ->view('emails.appointment_cancelled');
    }
}