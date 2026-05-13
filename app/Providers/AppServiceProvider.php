<?php

namespace App\Providers;

use App\Services\AI\Contracts\GeneratesItineraryContent;
use App\Services\AI\FakeItineraryContentGenerator;
use App\Services\AI\GeminiItineraryContentGenerator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(GeneratesItineraryContent::class, function ($app) {
            return config('services.gemini.api_key')
                ? $app->make(GeminiItineraryContentGenerator::class)
                : $app->make(FakeItineraryContentGenerator::class);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
