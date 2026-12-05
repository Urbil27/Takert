<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_register_after_accepting_the_privacy_policy(): void
    {
        $this->post(route('register'), [
            'name' => 'Ane',
            'email' => 'ane@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'privacy_policy' => '1',
        ])->assertRedirect(route('establishment.show'));

        $this->assertAuthenticated();
    }

    public function test_privacy_policy_must_be_accepted(): void
    {
        $this->post(route('register'), [
            'name' => 'Ane',
            'email' => 'ane@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('privacy_policy');

        $this->assertGuest();
    }
}
