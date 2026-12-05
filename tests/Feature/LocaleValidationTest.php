<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_messages_are_translated_to_spanish(): void
    {
        $this->actingAs(User::factory()->create())
            ->withHeader('Accept-Language', 'es-ES')
            ->post(route('establishment.store'), [])
            ->assertSessionHasErrors(['province_id' => 'El campo provincia es obligatorio.']);
    }
}
