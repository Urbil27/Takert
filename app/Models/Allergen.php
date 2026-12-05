<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * One of the fourteen allergens EU Regulation 1169/2011 requires menus to
 * declare. The catalogue is seeded by its migration.
 */
class Allergen extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'code',
    ];

    /** @return BelongsToMany<Product, $this> */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function label(): string
    {
        return __("allergens.{$this->code}");
    }

    public function imageUrl(): string
    {
        return asset("img/allergens/{$this->code}.png");
    }
}
