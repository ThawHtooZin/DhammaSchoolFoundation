<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommerceAuthenticationBoundaryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['sanctum.stateful' => ['localhost:5173']]);
        $this->withHeader('Origin', 'http://localhost:5173');
    }

    public function test_existing_public_authentication_remains_separate_from_management_dashboard_access(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Commerce User',
            'email' => 'commerce-user@example.com',
            'code' => $this->registrationCode('commerce-user@example.com'),
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ])
            ->assertCreated()
            ->assertJsonMissingPath('token');

        $user = User::query()->where('email', 'commerce-user@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user, 'web');
        $this->get('/admin/items')->assertRedirect(route('admin.login'));
    }
}
