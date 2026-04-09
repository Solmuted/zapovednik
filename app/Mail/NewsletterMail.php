<?php
namespace App\Mail;

use App\Models\News;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterMail extends Mailable {
    use Queueable, SerializesModels;

    public News $news;

    public function __construct(News $news) {
        $this->news = $news;
    }

    public function envelope(): Envelope {
        return new Envelope(
            subject: 'Новая новость: ' . $this->news->title
        );
    }

    public function content(): Content {
        return new Content(
            view: 'emails.newsletter',
            with: ['news' => $this->news]
        );
    }
}