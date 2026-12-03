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
            ->get('/misEstablecimientos')
            ->assertOk()
            ->assertSee('Mi establecimiento')
            ->assertSee('Crear establecimiento')
            ->assertDontSee('Mis establecimientos');
    }

    public function test_users_cannot_create_a_second_establishment(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/crearEstablecimiento', $this->establishmentData('Principal'))
            ->assertRedirect();

        $establishmentId = DB::table('establecimientos')
            ->where('userId', $user->id)
            ->value('id');

        $this->assertNotNull($establishmentId);
        $this->actingAs($user->fresh())
            ->get('/misEstablecimientos')
            ->assertRedirect("/misEstablecimientos/{$establishmentId}");

        $this->post('/crearEstablecimiento', $this->establishmentData('Segundo'))
            ->assertRedirect("/misEstablecimientos/{$establishmentId}")
            ->assertSessionHas('status', 'Tu cuenta ya tiene un establecimiento asignado.');

        $this->assertSame(
            1,
            DB::table('establecimientos')->where('userId', $user->id)->count()
        );
    }

    private function establishmentData(string $name): array
    {
        return [
            'name' => $name,
            'cif' => 'B12345678',
            'direccion' => 'Calle de prueba 1',
            'provincia' => 28,
            'municipio' => 28079,
            'telefono' => '600000000',
        ];
    }
}
