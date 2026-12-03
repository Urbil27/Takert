<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SingleEstablishmentPerUserTest extends TestCase
{
    use DatabaseTransactions;

    public function test_users_without_an_establishment_see_the_single_establishment_setup(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/my-establishments')
            ->assertOk()
            ->assertSee('Mi establecimiento')
            ->assertSee('Crear establecimiento')
            ->assertDontSee('Mis establecimientos');
    }

    public function test_users_cannot_create_a_second_establishment(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/create-establishment', $this->establishmentData('Principal'))
            ->assertRedirect();

        $establishmentId = DB::table('establishments')
            ->where('user_id', $user->id)
            ->value('id');

        $this->assertNotNull($establishmentId);
        $this->actingAs($user->fresh())
            ->get('/my-establishments')
            ->assertRedirect("/my-establishments/{$establishmentId}");

        $this->post('/create-establishment', $this->establishmentData('Segundo'))
            ->assertRedirect("/my-establishments/{$establishmentId}")
            ->assertSessionHas('status', 'Tu cuenta ya tiene un establecimiento asignado.');

        $this->assertSame(
            1,
            DB::table('establishments')->where('user_id', $user->id)->count()
        );
    }

    private function establishmentData(string $name): array
    {
        return [
            'name' => $name,
            'address' => 'Calle de prueba 1',
            'province_id' => 28,
            'municipality_id' => 28079,
            'phone' => '600000000',
        ];
    }
}
