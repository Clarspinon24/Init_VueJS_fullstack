<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ApiKeyCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_the_api_token_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/api')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('API/Index')
                ->has('tokens', 0)
                ->where('availablePermissions', ['create', 'read', 'update', 'delete'])
                ->where('defaultPermissions', ['read'])
                ->where('auth.user.id', $user->id));
    }

    public function test_authenticated_user_can_open_the_api_key_create_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/api/create')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('API/Create')
                ->where('auth.user.id', $user->id));
    }

    public function test_guests_cannot_open_the_api_key_create_page(): void
    {
        $this->get('/api/create')->assertUnauthorized();
    }
}
