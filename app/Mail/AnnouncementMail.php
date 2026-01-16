<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AnnouncementMail extends Mailable
{
    use Queueable, SerializesModels;

    
    public $announcement;

    
    public function __construct($announcement)
    {
        $this->announcement = $announcement;
    }

   
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Announcement: ' . $this->announcement['title'],
        );
    }

   
    
    public function content(): Content
    {
        return new Content(
            view: 'emails.announcement', 
        );
    }

    public function attachments(): array
    {
        return [];
    }
}