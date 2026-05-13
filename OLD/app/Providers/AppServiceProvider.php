<?php

namespace App\Providers;

use App\Services\AI\Contracts\GeneratesItineraryContent;
use App\Services\AI\FakeItineraryContentGenerator;
use App\Services\AI\GeminiItineraryContentGenerator;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Routing\Route;
use Illuminate\Support\Str;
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
        Scramble::configure()
            ->routes(function (Route $route): bool {
                return Str::startsWith($route->uri, 'api/');
            })
            ->withDocumentTransformers(function (OpenApi $openApi): void {
                $openApi->secure(SecurityScheme::http('bearer'));
            });
    }
}
