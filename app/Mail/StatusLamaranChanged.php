<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Application; // <--- Import Model Application

class StatusLamaranChanged extends Mailable
{
    use Queueable, SerializesModels;

    public $application; // Variable public biar bisa dibaca di view

    // 1. Terima data application saat class ini dipanggil
    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    // 2. Tentukan Subject dan View emailnya
    public function build()
    {
        return $this->subject('Update Status Lamaran Kerja - Laku')
                    ->view('emails.status_changed'); // Kita akan buat view ini di langkah selanjutnya
    }
}