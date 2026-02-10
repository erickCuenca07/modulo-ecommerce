<?php

namespace Modules\Ecommerce\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Modules\Ecommerce\Emails\WelcomeEmail;

class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected User $user;

    protected string $locale;

    public $tries = 3;

    public $timeout = 60;

    public function __construct(User $user, string $locale = 'es')
    {
        $this->user = $user;
        $this->locale = in_array($locale, ['es', 'en', 'de'], true) ? $locale : 'es';
        $this->onQueue('mails');
    }

    public function handle(): void
    {
        App::setLocale($this->locale);

        Mail::to($this->user->email)->send(new WelcomeEmail($this->user));
    }
}
