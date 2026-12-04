<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // In dev, lazy loading (N+1) throws an exception. In production it stays silent.
        Model::preventLazyLoading(! $this->app->environment('production'));
    }
}