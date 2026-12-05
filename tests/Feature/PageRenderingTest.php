<?php

namespace Tests\Feature;

use App\Enums\MenuType;
use App\Models\Establishment;
use App\Models\Menu;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageRenderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_pages_render(): void
    {
        foreach (['home', 'privacy-policy', 'login', 'register', 'password.request'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_owner_pages_render(): void
    {
        $product = Product::factory()->create();
        $menu = $product->section->menu;
        $establishment = $menu->establishment;
        $establishment->update(['latitude' => 40.4, 'longitude' => -3.7]);

        $this->actingAs($establishment->user);
        $this->get(route('establishment.show'))->assertOk()->assertSee($menu->name)->assertSee('<svg', false);
        $this->get(route('establishment.location.edit'))->assertOk()->assertSee('data-map-picker', false);
        $this->get(route('menus.edit', $menu))->assertOk();
        $this->get(route('profile.edit'))->assertOk();
    }

    public function test_pdf_menus_render_in_the_viewer(): void
    {
        $menu = Menu::factory()->create(['type' => MenuType::Pdf, 'pdf_path' => 'pdf/carta.pdf']);

        $this->get(route('public.menu', [$menu->establishment, $menu]))
            ->assertOk()
            ->assertSee('vendor/pdfjs/web/viewer.html', false);

        $this->actingAs($menu->establishment->user)
            ->get(route('menus.edit', $menu))
            ->assertOk()
            ->assertSee('storage/pdf/carta.pdf', false);
    }

    public function test_set_menus_show_a_single_price(): void
    {
        $product = Product::factory()->create(['price' => 4.75]);
        $menu = $product->section->menu;
        $menu->update(['type' => MenuType::SetMenu, 'price' => 15]);

        $this->get(route('public.menu', [$menu->establishment, $menu]))
            ->assertOk()
            ->assertSee('15.00€')
            ->assertDontSee('4.75€');
    }

    public function test_establishment_without_location_renders_without_map(): void
    {
        $establishment = Establishment::factory()->create();

        $this->get(route('public.establishment', $establishment))
            ->assertOk()
            ->assertDontSee('data-map', false);
    }
}
