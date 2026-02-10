<?php

namespace Modules\Ecommerce\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $tries = 3;
    public $timeout = 60;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('emails.welcome.subject'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'ecommerce::emails.welcome',
            with: [
                'user' => $this->user,
                'greeting' => __('emails.welcome.greeting', ['name' => $this->user->name]),
                'intro' => __('emails.welcome.intro'),
                'action' => __('emails.welcome.action'),
                'outro' => __('emails.welcome.outro'),
                'salutation' => __('emails.welcome.salutation'),
                'ctaUrl' => url('/'),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
