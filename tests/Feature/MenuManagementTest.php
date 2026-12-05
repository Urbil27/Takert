<?php

namespace Tests\Feature;

use App\Enums\MenuType;
use App\Models\Establishment;
use App\Models\Menu;
use App\Models\Product;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_a_card_menu(): void
    {
        $establishment = Establishment::factory()->create();

        $response = $this->actingAs($establishment->user)->post(route('menus.store'), [
            'name' => 'Carta',
            'icon' => 'wine',
            'type' => 'card',
            'price' => '99', // ignored for card menus
        ]);

        $menu = $establishment->menus()->sole();
        $response->assertRedirect(route('menus.edit', $menu));
        $this->assertSame(MenuType::Card, $menu->type);
        $this->assertNull($menu->price);
    }

    public function test_set_menus_require_a_price(): void
    {
        $establishment = Establishment::factory()->create();

        $this->actingAs($establishment->user)
            ->post(route('menus.store'), ['name' => 'Menú', 'icon' => 'food', 'type' => 'set_menu'])
            ->assertSessionHasErrors('price');

        $this->post(route('menus.store'), ['name' => 'Menú', 'icon' => 'food', 'type' => 'set_menu', 'price' => '12.50']);
        $this->assertSame('12.50', $establishment->menus()->sole()->price);
    }

    public function test_pdf_menus_store_the_uploaded_document(): void
    {
        Storage::fake('public');
        $establishment = Establishment::factory()->create();

        $this->actingAs($establishment->user)->post(route('menus.store'), [
            'name' => 'PDF',
            'icon' => 'food',
            'type' => 'pdf',
            'pdf' => UploadedFile::fake()->create('menu.pdf', 100, 'application/pdf'),
        ]);

        $menu = $establishment->menus()->sole();
        $this->assertTrue($menu->isPdf());
        Storage::disk('public')->assertExists($menu->pdf_path);
    }

    public function test_owner_can_update_name_notes_and_publication(): void
    {
        $menu = Menu::factory()->create();

        $this->actingAs($menu->establishment->user)
            ->patch(route('menus.update', $menu), ['name' => 'Nueva', 'header_note' => 'Hola'])
            ->assertRedirect(route('menus.edit', $menu));
        $this->patch(route('menus.update', $menu), ['is_published' => '0']);
        $this->patch(route('menus.update', $menu), ['header_note' => '']);

        $menu->refresh();
        $this->assertSame('Nueva', $menu->name);
        $this->assertNull($menu->header_note);
        $this->assertFalse($menu->is_published);
    }

    public function test_deleting_a_menu_removes_its_content_and_files(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->create('dish.png', 20, 'image/png')->store('products', 'public');
        $product = Product::factory()->create(['image_path' => $image]);
        $menu = $product->section->menu;

        $this->actingAs($menu->establishment->user)
            ->delete(route('menus.destroy', $menu))
            ->assertRedirect(route('establishment.show'));

        $this->assertModelMissing($menu);
        $this->assertModelMissing($product);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_other_users_cannot_manage_the_menu(): void
    {
        $menu = Menu::factory()->create();
        $section = Section::factory()->for($menu)->create();
        $product = Product::factory()->for($section)->create();
        $intruder = User::factory()->create();

        $this->actingAs($intruder);
        $this->get(route('menus.edit', $menu))->assertForbidden();
        $this->patch(route('menus.update', $menu), ['name' => 'x'])->assertForbidden();
        $this->delete(route('menus.destroy', $menu))->assertForbidden();
        $this->post(route('sections.store', $menu), ['name' => 'x'])->assertForbidden();
        $this->delete(route('sections.destroy', $section))->assertForbidden();
        $this->post(route('products.store', $section), ['name' => 'x'])->assertForbidden();
        $this->patch(route('products.status', $product), ['is_visible' => '0'])->assertForbidden();
        $this->delete(route('products.destroy', $product))->assertForbidden();

        $this->assertModelExists($menu);
        $this->assertModelExists($product);
    }

    public function test_editor_renders_sections_and_products(): void
    {
        $product = Product::factory()->create(['name' => 'Croquetas']);
        $menu = $product->section->menu;

        $this->actingAs($menu->establishment->user)
            ->get(route('menus.edit', $menu))
            ->assertOk()
            ->assertSee($product->section->name)
            ->assertSee('Croquetas');
    }
}
