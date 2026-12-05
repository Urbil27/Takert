<?php

namespace Database\Seeders;

use App\Models\Allergen;
use App\Models\Establishment;
use App\Models\Menu;
use App\Models\Product;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo data for local development: `php artisan db:seed`.
 * Log in as demo@example.com / password.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create(['name' => 'Demo', 'email' => 'demo@example.com']);
        $establishment = Establishment::factory()->for($user)->create(['name' => 'Casa Demo']);
        $menu = Menu::factory()->for($establishment)->create([
            'name' => 'Carta de temporada',
            'header_note' => 'Pregunte al equipo por opciones sin gluten.',
        ]);
        $allergens = Allergen::all();

        Section::factory()
            ->for($menu)
            ->count(3)
            ->has(Product::factory()->count(4))
            ->create()
            ->each(fn (Section $section) => $section->products->each(
                fn (Product $product) => $product->allergens()->attach($allergens->random(2)),
            ));
    }
}
