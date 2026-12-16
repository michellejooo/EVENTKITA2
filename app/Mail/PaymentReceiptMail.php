<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public Registration $registration;

    public function __construct(Registration $registration)
    {
        $this->registration = $registration;
    }

    public function build()
    {
        $eventTitle = $this->registration->event->title ?? 'Event Kampus';
        return $this->subject('Bukti Pembayaran & E-Tiket: ' . $eventTitle . ' — EVENT.KITA')
                    ->view('emails.payment-receipt');
    }
}