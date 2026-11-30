<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Affectation;
use App\Models\Personnel;
use App\Models\Conge;
use App\Models\User;
use App\Models\Equipement;
use App\Models\Patrouille;
use App\Observers\AuditObserver;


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
        User::observe(AuditObserver::class);
        Personnel::observe(AuditObserver::class);
        Affectation::observe(AuditObserver::class);
        Conge::observe(AuditObserver::class);
        Equipement::observe(AuditObserver::class);
        Patrouille::observe(AuditObserver::class);
    }
}
