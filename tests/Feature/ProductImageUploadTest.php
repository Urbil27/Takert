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
        $establishmentId = DB::table('establishments')->insertGetId([
            'name' => 'Test',
            'address' => 'Test',
            'province_id' => 1,
            'municipality_id' => 1,
            'phone' => '600000000',
            'user_id' => $user->id,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $menuId = DB::table('menus')->insertGetId([
            'establishment_id' => $establishmentId,
            'name' => 'Test',
            'icon' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $sectionId = DB::table('sections')->insertGetId([
            'menu_id' => $menuId,
            'name' => 'Test',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->actingAs($user)
            ->post('/create-product', [
                'image' => UploadedFile::fake()->image('producto.png'),
                'title' => 'Producto de prueba',
                'description' => 'Descripción de prueba',
                'price' => 1.5,
                'section_id' => $sectionId,
                'menu_id' => $menuId,
                'establishment_id' => $establishmentId,
            ])
            ->assertRedirect("/my-establishments/{$establishmentId}/{$menuId}");

        $product = DB::table('products')->where('section_id', $sectionId)->first();

        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
    }
}
