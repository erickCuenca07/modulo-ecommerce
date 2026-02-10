<?php

namespace Modules\Ecommerce\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array<string, array<int, string>>
     */
    protected $listen = [
        \Modules\Ecommerce\Events\OrderCompleted::class => [
            \Modules\Ecommerce\Listeners\ReduceProductStock::class,
            \Modules\Ecommerce\Listeners\CreateShipment::class,
            \Modules\Ecommerce\Listeners\SendOrderConfirmationEmail::class,
        ],
        \Modules\Ecommerce\Events\OrderPartialStock::class => [
            \Modules\Ecommerce\Listeners\NotifyPartialStock::class,
        ],
    ];

    /**
     * Indicates if events should be discovered.
     *
     * @var bool
     */
    protected static $shouldDiscoverEvents = true;

    /**
     * Configure the proper event listeners for email verification.
     */
    protected function configureEmailVerification(): void {}
}
