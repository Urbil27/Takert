<?php

namespace App\Enums;

enum MenuIcon: string
{
    case Food = 'food';
    case Wine = 'wine';
    case Dessert = 'dessert';

    public function label(): string
    {
        return __(ucfirst($this->value));
    }

    public function imageUrl(): string
    {
        return asset("img/menu-icons/{$this->value}.png");
    }
}
