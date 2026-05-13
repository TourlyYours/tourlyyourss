<?php

namespace App\Support;

class ImageCatalog
{
    public static function destination(?string $name = null, ?string $province = null): string
    {
        $haystack = strtolower(trim(($name ?? '').' '.($province ?? '')));

        $map = [
            'angono' => 'angono.jpg',
            'rizal' => 'daranak-falls.jpg',
            'daranak' => 'daranak-falls.jpg',
            'cawa-cawa' => 'cavite.jpg',
            'cavite' => 'cavite.jpg',
            'mt. cristobal' => 'quezon.jpg',
            'mt cristobal' => 'quezon.jpg',
            'taal' => 'taal-volcano.jpg',
            'tagaytay' => 'tagaytay.jpg',
            'villa escudero' => 'villa-escudero.jpg',
            'lucban' => 'lucban.jpg',
            'pagsanjan' => 'pagsanjan-falls.jpg',
            'enchanted kingdom' => 'enchanted-kingdom.jpg',
            'caleruega' => 'caleruega.jpg',
            'nasugbu' => 'nasugbu.jpg',
            'pansol' => 'pansol.jpg',
            'calamba' => 'pansol.jpg',
            'quezon' => 'quezon.jpg',
            'batangas' => 'batangas.jpg',
            'laguna' => 'laguna.jpg',
            'calabarzon' => 'calabarzon.jpg',
            'beach' => 'beach.jpg',
            'falls' => 'waterfall.jpg',
        ];

        foreach ($map as $needle => $file) {
            if (str_contains($haystack, $needle)) {
                return asset('images/locations/'.$file);
            }
        }

        return asset('images/locations/philippines-travel.png');
    }

    public static function itinerary(?string $title = null, ?string $scope = null): string
    {
        return self::destination($title, $scope);
    }

    public static function agency(?string $agencyName = null, ?string $province = null): string
    {
        $haystack = strtolower(trim(($agencyName ?? '').' '.($province ?? '')));

        $map = [
            'angono' => 'angono.jpg',
            'rizal' => 'rizal.jpg',
            'cavite' => 'cavite.jpg',
            'batangas' => 'batangas.jpg',
            'quezon' => 'quezon.jpg',
            'laguna' => 'laguna.jpg',
        ];

        foreach ($map as $needle => $file) {
            if (str_contains($haystack, $needle)) {
                return asset('images/locations/'.$file);
            }
        }

        return asset('images/locations/travel-agency.jpg');
    }

    public static function resolve(?string $imageUrl, string $fallbackUrl): string
    {
        if (blank($imageUrl)) {
            return $fallbackUrl;
        }

        if (str_starts_with($imageUrl, 'http://') || str_starts_with($imageUrl, 'https://')) {
            return $imageUrl;
        }

        if (str_starts_with($imageUrl, '/')) {
            return asset(ltrim($imageUrl, '/'));
        }

        return $imageUrl;
    }
}
