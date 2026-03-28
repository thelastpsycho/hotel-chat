<?php

namespace App\Providers;

use Illuminate\Auth\Events\Authenticated;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Listeners\AuditLogListener;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        // Authentication events (AUDIT-01)
        Login::class => [
            AuditLogListener::class,
        ],
        Logout::class => [
            AuditLogListener::class,
        ],
        PasswordReset::class => [
            // Add listener if needed for password reset tracking
        ],

        // Model events (AUDIT-02)
        // Note: Model events are handled via Observers in AppServiceProvider
        // This is a cleaner approach than registering individual events here
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
