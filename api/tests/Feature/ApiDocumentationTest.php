<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiDocumentationTest extends TestCase
{
    public function test_openapi_json_is_available_in_local_environment(): void
    {
        $response = $this->getJson('/docs/api.json');

        $response
            ->assertOk()
            ->assertJsonStructure(['openapi', 'info', 'paths', 'components'])
            ->assertJsonPath('info.title', 'TourlyYours API Docs')
            ->assertJsonPath('info.version', 'v1');
    }

    public function test_openapi_json_documents_public_and_protected_auth_routes_correctly(): void
    {
        $document = $this->getJson('/docs/api.json')->json();

        $this->assertSame([], $document['paths']['/ping']['get']['security']);
        $this->assertSame([], $document['paths']['/v1/auth/login']['post']['security']);
        $this->assertSame([], $document['paths']['/v1/auth/register']['post']['security']);
        $this->assertSame([['bearerAuth' => []]], $document['paths']['/v1/auth/me']['get']['security']);
        $this->assertSame([['bearerAuth' => []]], $document['paths']['/v1/admin/dashboard']['get']['security']);
        $this->assertArrayHasKey('bearerAuth', $document['components']['securitySchemes']);
    }
}
