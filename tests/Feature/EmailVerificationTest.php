<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    public function test_unverified_users_can_access_the_registration_step()
    {
        $user = new User();
        $user->email_verified_at = null;

        $this->actingAs($user)
            ->followingRedirects()
            ->get('/registrar-establecimiento')
            ->assertOk()
            ->assertSee('Mi establecimiento');
    }

    public function test_users_are_not_required_to_verify_their_email()
    {
        $this->assertNotInstanceOf(MustVerifyEmail::class, new User());
    }
}
