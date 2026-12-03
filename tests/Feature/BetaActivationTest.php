<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class BetaActivationTest extends TestCase
{
    public function test_users_can_access_establishments_without_beta_activation()
    {
        $user = new User();
        $user->beta_active = false;

        $this->actingAs($user)
            ->get('/misEstablecimientos')
            ->assertOk();
    }
}
