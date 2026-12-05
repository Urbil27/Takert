<?php

namespace Database\Factories;

use App\Enums\MenuIcon;
use App\Enums\MenuType;
use App\Models\Establishment;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Menu> */
class MenuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'establishment_id' => Establishment::factory(),
            'name' => fake()->words(2, true),
            'icon' => MenuIcon::Food,
            'type' => MenuType::Card,
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }
}
