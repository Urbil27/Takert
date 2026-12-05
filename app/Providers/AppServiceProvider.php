<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Surface N+1 queries, silently discarded attributes and typos in
        // attribute names while developing and testing.
        Model::shouldBeStrict(! $this->app->isProduction());
    }
}
