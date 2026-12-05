<?php

namespace Database\Factories;

use App\Models\Menu;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Section> */
class SectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'menu_id' => Menu::factory(),
            'name' => fake()->word(),
        ];
    }
}
