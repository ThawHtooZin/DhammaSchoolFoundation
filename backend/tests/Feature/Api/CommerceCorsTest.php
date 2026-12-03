<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class CommerceCorsTest extends TestCase
{
    public function test_preflight_allows_the_configured_frontend_origin_and_credentials(): void
    {
        $origin = 'https://react.example.test';
        config(['cors.allowed_origins' => [$origin]]);

        $response = $this->call('OPTIONS', '/api/items', [], [], [], [
            'HTTP_ORIGIN' => $origin,
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'accept,content-type,x-xsrf-token',
        ]);

        $response->assertNoContent();
        $response->assertHeader('Access-Control-Allow-Origin', $origin);
        $response->assertHeader('Access-Control-Allow-Credentials', 'true');

        $allowedMethods = $response->headers->get('Access-Control-Allow-Methods');
        $allowedHeaders = strtolower((string) $response->headers->get('Access-Control-Allow-Headers'));

        $this->assertIsString($allowedMethods);
        $this->assertStringContainsString('GET', $allowedMethods);
        $this->assertStringContainsString('accept', $allowedHeaders);
        $this->assertStringContainsString('content-type', $allowedHeaders);
        $this->assertStringContainsString('x-xsrf-token', $allowedHeaders);
    }
}
