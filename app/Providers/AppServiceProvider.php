<?php

namespace App\Providers;

use App\Models\SurveyForm;
use App\Policies\SurveyFormPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(SurveyForm::class, SurveyFormPolicy::class);
    }
}
