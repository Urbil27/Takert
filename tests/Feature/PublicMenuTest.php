<?php

namespace Tests\Feature;

use App\Models\Allergen;
use App\Models\Establishment;
use App\Models\Menu;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_establishment_page_lists_only_published_menus(): void
    {
        $establishment = Establishment::factory()->create();
        Menu::factory()->for($establishment)->create(['name' => 'Visible']);
        Menu::factory()->for($establishment)->unpublished()->create(['name' => 'Borrador']);

        $this->get(route('public.establishment', $establishment))
            ->assertOk()
            ->assertSee('Visible')
            ->assertDontSee('Borrador');
    }

    public function test_published_menu_shows_visible_products_with_allergens(): void
    {
        $product = Product::factory()->create(['name' => 'Croquetas']);
        $product->allergens()->attach(Allergen::where('code', 'eggs')->value('id'));
        Product::factory()->hidden()->for($product->section)->create(['name' => 'Secreto']);
        $menu = $product->section->menu;

        $this->get(route('public.menu', [$menu->establishment, $menu]))
            ->assertOk()
            ->assertSee('Croquetas')
            ->assertSee('img/allergens/eggs.png')
            ->assertDontSee('Secreto');
    }

    public function test_unpublished_menus_are_hidden_from_customers_but_previewable_by_the_owner(): void
    {
        $menu = Menu::factory()->unpublished()->create();
        $url = route('public.menu', [$menu->establishment, $menu]);

        $this->get($url)->assertNotFound();
        $this->actingAs($menu->establishment->user)->get($url)->assertOk();
    }

    public function test_menu_must_belong_to_the_establishment_in_the_url(): void
    {
        $menu = Menu::factory()->create();
        $otherEstablishment = Establishment::factory()->create();

        $this->get(route('public.menu', [$otherEstablishment, $menu]))->assertNotFound();
    }

    public function test_search_finds_establishments_by_location(): void
    {
        Establishment::factory()->create(['name' => 'Madrileño']);
        Establishment::factory()->create(['name' => 'Bilbaíno', 'province_id' => 48, 'municipality_id' => 48020]);

        $this->get(route('search', ['province_id' => 28, 'municipality_id' => 28079]))
            ->assertOk()
            ->assertSee('Madrileño')
            ->assertDontSee('Bilbaíno');
    }
}
