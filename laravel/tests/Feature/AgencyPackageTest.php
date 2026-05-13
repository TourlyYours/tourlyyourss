<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AgencyProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgencyPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_agency_can_create_package(): void
    {
        $agencyUser = User::factory()->create([
            'role' => UserRole::TravelAgency,
            'profile_completed' => true,
        ]);

        AgencyProfile::create([
            'user_id' => $agencyUser->id,
            'agency_name' => 'Sample Agency',
            'slug' => 'sample-agency',
            'verification_status' => 'approved',
        ]);

        $response = $this->actingAs($agencyUser)->post(route('agency.packages.store'), [
            'title' => 'Heritage Food Package',
            'description' => 'Culture and food route.',
            'package_type' => 'Culture Heritage Tour',
            'price_from' => 4000,
            'price_to' => 6500,
            'duration_days' => 2,
            'destination_coverage' => 'Lucban, Tiaong',
            'feature_tags' => 'culture heritage, food dining',
            'contact_link' => 'https://example.com/contact',
            'visibility_status' => 'published',
        ]);

        $response->assertRedirect(route('agency.packages.index'));
        $this->assertDatabaseHas('agency_packages', [
            'title' => 'Heritage Food Package',
            'visibility_status' => 'published',
            'agency_profile_id' => $agencyUser->agencyProfile->id,
        ]);
    }
}
