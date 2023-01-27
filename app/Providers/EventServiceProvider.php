<?php

namespace App\Providers;

use App\Models\Collection;
use App\Models\CollectionDetail;
use App\Models\Deposit;
use App\Observers\CollectionDetailObserver;
use App\Observers\CollectionObserver;
use App\Observers\DepositObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        Collection::observe(CollectionObserver::class);
        CollectionDetail::observe(CollectionDetailObserver::class);
        Deposit::observe(DepositObserver::class);

    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
