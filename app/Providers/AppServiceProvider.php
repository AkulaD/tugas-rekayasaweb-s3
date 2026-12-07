<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
// use Illuminate\Support\Facades\Artisan;
// use Illuminate\Support\Facades\Schema;
// use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // if (config('app.env') === 'production') {
        //     URL::forceScheme('https');

        //     try {
        //         if (!Schema::hasTable('users') || !Schema::hasTable('company_profiles')) {
        //             Artisan::call('migrate', ['--force' => true]);
        //             Artisan::call('db:seed', ['--force' => true]);
        //         }
        //     } catch (\Throwable $e) {
        //         report($e);
        //     }
        // }
    }
}