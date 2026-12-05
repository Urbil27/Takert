<?php

namespace Tests\Feature;

use App\Models\Establishment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EstablishmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('establishment.show'))->assertRedirect(route('login'));
    }

    public function test_users_without_an_establishment_see_the_setup_form(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('establishment.show'))
            ->assertOk()
            ->assertSee('Create establishment');
    }

    public function test_users_can_create_their_establishment(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('establishment.store'), $this->validData())
            ->assertRedirect(route('establishment.show'));

        $this->assertDatabaseHas('establishments', ['user_id' => $user->id, 'name' => 'Casa Pepe']);
        $this->get(route('establishment.show'))->assertOk()->assertSee('Casa Pepe');
    }

    public function test_users_cannot_create_a_second_establishment(): void
    {
        $establishment = Establishment::factory()->create();

        $this->actingAs($establishment->user)
            ->post(route('establishment.store'), $this->validData())
            ->assertRedirect(route('establishment.show'))
            ->assertSessionHas('status', 'Your account already has an establishment assigned.');

        $this->assertSame(1, Establishment::where('user_id', $establishment->user_id)->count());
    }

    public function test_establishment_data_is_validated(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('establishment.store'), ['name' => ''])
            ->assertSessionHasErrors(['name', 'phone', 'address', 'province_id', 'municipality_id']);
    }

    public function test_owner_can_set_the_location(): void
    {
        $establishment = Establishment::factory()->create();

        $this->actingAs($establishment->user)
            ->put(route('establishment.location.update'), ['latitude' => 43.2630, 'longitude' => -2.9350])
            ->assertRedirect(route('establishment.show'));

        $this->assertEqualsWithDelta(43.2630, $establishment->fresh()->latitude, 0.0001);
    }

    public function test_location_must_be_valid_coordinates(): void
    {
        $establishment = Establishment::factory()->create();

        $this->actingAs($establishment->user)
            ->put(route('establishment.location.update'), ['latitude' => 120, 'longitude' => 'x'])
            ->assertSessionHasErrors(['latitude', 'longitude']);
    }

    /** @return array<string, mixed> */
    private function validData(): array
    {
        return [
            'name' => 'Casa Pepe',
            'phone' => '600000000',
            'address' => 'Calle Mayor 1',
            'province_id' => 28,
            'municipality_id' => 28079,
        ];
    }
}
