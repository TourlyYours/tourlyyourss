<?php

namespace App\Services\AI\Contracts;

interface GeneratesItineraryContent
{
    public function generate(array $payload): array;
}
