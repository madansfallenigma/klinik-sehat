<?php

namespace App\Providers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Policies\PembayaranPolicy;
use App\Policies\ReservasiPolicy;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();
        Carbon::setLocale(config('app.locale'));
        Gate::policy(Reservasi::class, ReservasiPolicy::class);
        Gate::policy(Pembayaran::class, PembayaranPolicy::class);
    }
}
