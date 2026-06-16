<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_creates_a_regular_user(): void
    {
        $response = $this->post(route('register.store'), [
            'user_name' => 'new-user',
            'full_name' => 'New User',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'user_name' => 'new-user',
            'full_name' => 'New User',
            'role' => 'user',
        ]);
    }
}
