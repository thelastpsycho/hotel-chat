<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use App\Observers\ModelObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register model observers for audit logging (AUDIT-02)
        Hotel::observe(ModelObserver::class);
        Room::observe(ModelObserver::class);
        User::observe(ModelObserver::class);
    }
}
