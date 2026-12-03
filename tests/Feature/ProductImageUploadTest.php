<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageUploadTest extends TestCase
{
    use DatabaseTransactions;

    public function test_product_creation_stores_the_uploaded_image()
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $now = now();
        $establecimientoId = DB::table('establecimientos')->insertGetId([
            'nombre' => 'Test',
            'cif' => 'B12345678',
            'direccion' => 'Test',
            'provincia' => 1,
            'municipio' => 1,
            'telefono' => '600000000',
            'userId' => $user->id,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $cartaId = DB::table('cartas')->insertGetId([
            'establecimientoId' => $establecimientoId,
            'nombre' => 'Test',
            'icono' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $seccionId = DB::table('secciones')->insertGetId([
            'cartaId' => $cartaId,
            'nombre' => 'Test',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->actingAs($user)
            ->post('/crearProducto', [
                'imagen' => UploadedFile::fake()->image('producto.png'),
                'titulo' => 'Producto de prueba',
                'descripcion' => 'Descripción de prueba',
                'precio' => 1.5,
                'seccionId' => $seccionId,
                'id' => $cartaId,
                'establecimientoId' => $establecimientoId,
            ])
            ->assertRedirect("/misEstablecimientos/{$establecimientoId}/{$cartaId}");

        $producto = DB::table('productos')->where('seccionId', $seccionId)->first();

        $this->assertNotNull($producto->imagen);
        Storage::disk('public')->assertExists($producto->imagen);
    }
}
