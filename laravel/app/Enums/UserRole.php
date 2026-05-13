<?php

namespace App\Enums;

enum UserRole: string
{
    case Traveler = 'traveler';
    case TravelAgency = 'travel_agency';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Traveler => 'Traveler',
            self::TravelAgency => 'Travel Agency',
            self::Admin => 'Admin',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Traveler => 'traveler.dashboard',
            self::TravelAgency => 'agency.dashboard',
            self::Admin => 'admin.dashboard',
        };
    }
}
