<?php

namespace Tests\Feature;

use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;
use Tests\TestCase;

class ApiDocumentationTest extends TestCase
{
    public function test_openapi_json_is_available_in_local_environment(): void
    {
        $response = $this->withoutMiddleware(RestrictedDocsAccess::class)
            ->getJson('/docs/api.json');

        $response
            ->assertOk()
            ->assertJsonPath('openapi', '3.1.0')
            ->assertJsonPath('info.title', 'TourlyYours API Docs')
            ->assertJsonPath('info.version', 'v1');
    }

    public function test_openapi_json_documents_public_and_protected_auth_routes_correctly(): void
    {
        $document = $this->withoutMiddleware(RestrictedDocsAccess::class)
            ->getJson('/docs/api.json')
            ->json();

        $this->assertSame([], $document['paths']['/ping']['get']['security']);
        $this->assertSame([], $document['paths']['/v1/auth/login']['post']['security']);
        $this->assertSame([], $document['paths']['/v1/auth/register']['post']['security']);
        $this->assertArrayNotHasKey('security', $document['paths']['/v1/auth/me']['get']);
        $this->assertArrayHasKey('http', $document['components']['securitySchemes']);
    }
}
