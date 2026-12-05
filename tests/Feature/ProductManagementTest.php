<?php

namespace Tests\Feature;

use App\Models\Allergen;
use App\Models\Product;
use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_owner_can_manage_sections(): void
    {
        $section = Section::factory()->create();
        $menu = $section->menu;
        $this->actingAs($menu->establishment->user);

        $this->post(route('sections.store', $menu), ['name' => 'Postres'])->assertRedirect(route('menus.edit', $menu));
        $this->put(route('sections.update', $section), ['name' => 'Entrantes']);
        $this->assertSame('Entrantes', $section->fresh()->name);

        $this->delete(route('sections.destroy', $section))->assertRedirect(route('menus.edit', $menu));
        $this->assertModelMissing($section);
        $this->assertSame(['Postres'], $menu->sections()->pluck('name')->all());
    }

    public function test_owner_can_create_a_product_with_image_and_allergens(): void
    {
        $section = Section::factory()->create();
        $allergens = Allergen::whereIn('code', ['eggs', 'dairy'])->pluck('id')->all();

        $this->actingAs($section->menu->establishment->user)
            ->post(route('products.store', $section), [
                'name' => 'Tortilla',
                'description' => 'De patata',
                'price' => '8.50',
                'image' => UploadedFile::fake()->create('tortilla.png', 20, 'image/png'),
                'allergens' => $allergens,
            ])
            ->assertRedirect(route('menus.edit', $section->menu));

        $product = $section->products()->sole();
        $this->assertSame('8.50', $product->price);
        $this->assertEqualsCanonicalizing($allergens, $product->allergens->modelKeys());
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_updating_a_product_replaces_its_image_and_allergens(): void
    {
        $oldImage = UploadedFile::fake()->create('old.png', 20, 'image/png')->store('products', 'public');
        $product = Product::factory()->create(['image_path' => $oldImage]);
        $product->allergens()->attach(Allergen::where('code', 'fish')->value('id'));

        $this->actingAs($product->section->menu->establishment->user)
            ->put(route('products.update', $product), [
                'name' => 'Renamed',
                'image' => UploadedFile::fake()->create('new.png', 20, 'image/png'),
                'allergens' => [Allergen::where('code', 'soy')->value('id')],
            ]);

        $product->refresh();
        $this->assertSame('Renamed', $product->name);
        $this->assertSame(['soy'], $product->allergens->pluck('code')->all());
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_status_can_be_toggled_without_touching_other_data(): void
    {
        $product = Product::factory()->create();
        $product->allergens()->attach(Allergen::where('code', 'fish')->value('id'));
        $this->actingAs($product->section->menu->establishment->user);

        $this->patch(route('products.status', $product), ['is_sold_out' => '1']);
        $this->patch(route('products.status', $product), ['is_visible' => '0']);

        $product->refresh();
        $this->assertTrue($product->is_sold_out);
        $this->assertFalse($product->is_visible);
        $this->assertCount(1, $product->allergens);
    }

    public function test_deleting_a_product_removes_its_image(): void
    {
        $image = UploadedFile::fake()->create('dish.png', 20, 'image/png')->store('products', 'public');
        $product = Product::factory()->create(['image_path' => $image]);

        $this->actingAs($product->section->menu->establishment->user)
            ->delete(route('products.destroy', $product));

        $this->assertModelMissing($product);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_product_image_must_be_an_image(): void
    {
        $section = Section::factory()->create();

        $this->actingAs($section->menu->establishment->user)
            ->post(route('products.store', $section), [
                'name' => 'X',
                'image' => UploadedFile::fake()->create('virus.exe', 10),
            ])
            ->assertSessionHasErrors('image');
    }
}
