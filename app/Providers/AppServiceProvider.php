<?php

namespace App\Providers;

use App\Repositories\Eloquent\PaymentRepository ;
use App\Repositories\Interfaces\PaymentRepositoryInterface ;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentRepositoryInterface::class,PaymentRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::define('central-certificates', static fn ($user) =>
            config('registry.branch') === 'A' && $user->hasAnyRole(['Admin', 'شهادات'])
        );
        \Illuminate\Support\Facades\Gate::define('annual-registry', static fn ($user) =>
            in_array(config('registry.branch'), ['A', 'B'], true)
            && $user->hasAnyRole(['Admin', 'شهادات'])
        );

         // For Tailwind CSS (Laravel's default, no changes needed)
    Paginator::useTailwind();

    // For Bootstrap 5
    Paginator::useBootstrapFive();

    // For Bootstrap 4
    Paginator::useBootstrapFour();
    }
}
