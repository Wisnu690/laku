<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Application; 

class ApplicationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $application; 

    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            // Subject email kita buat dinamis sesuai nama pekerjaan
            subject: 'Status Lamaran: ' . $this->application->job->title, 
        );
    }

    public function content(): Content
    {
        return new Content(
            // Kita arahkan ke view yang sudah kita rencanakan
            view: 'emails.application_status', 
        );
    }

    public function attachments(): array
    {
        return [];
    }
}