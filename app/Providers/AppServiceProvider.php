<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Plant;
use App\Models\Departemen;
use App\Models\Room;
use App\Models\Media;
use App\Models\Grade;
use App\Observers\BookingObserver;
use App\Policies\AdminOnlyPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Booking::observe(BookingObserver::class);

        // Lock administrative resources to Admins only
        Gate::policy(User::class, AdminOnlyPolicy::class);
        Gate::policy(Plant::class, AdminOnlyPolicy::class);
        Gate::policy(Departemen::class, AdminOnlyPolicy::class);
        Gate::policy(Room::class, AdminOnlyPolicy::class);
        Gate::policy(Media::class, AdminOnlyPolicy::class);
        Gate::policy(Grade::class, AdminOnlyPolicy::class);
    }
}
