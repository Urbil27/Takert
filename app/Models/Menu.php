<?php

namespace App\Models;

use App\Enums\MenuIcon;
use App\Enums\MenuType;
use Database\Factories\MenuFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    /** @use HasFactory<MenuFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'type',
        'price',
        'pdf_path',
        'header_note',
        'footer_note',
        'is_published',
    ];

    protected $attributes = [
        'is_published' => true,
    ];

    protected static function booted(): void
    {
        static::deleting(fn (Menu $menu) => $menu->sections()->with('products')->get()->each->delete());

        // Remove the file only once the deletion is committed.
        static::deleted(function (Menu $menu) {
            if ($menu->pdf_path) {
                DB::afterCommit(fn () => Storage::disk('public')->delete($menu->pdf_path));
            }
        });
    }

    protected function casts(): array
    {
        return [
            'type' => MenuType::class,
            'icon' => MenuIcon::class,
            'price' => 'decimal:2',
            'is_published' => 'boolean',
        ];
    }

    /** @return BelongsTo<Establishment, $this> */
    public function establishment(): BelongsTo
    {
        return $this->belongsTo(Establishment::class);
    }

    /** @return HasMany<Section, $this> */
    public function sections(): HasMany
    {
        return $this->hasMany(Section::class);
    }

    /** @param Builder<Menu> $query */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function isPdf(): bool
    {
        return $this->type === MenuType::Pdf;
    }

    public function isSetMenu(): bool
    {
        return $this->type === MenuType::SetMenu;
    }

    public function pdfUrl(): ?string
    {
        return $this->pdf_path ? asset("storage/{$this->pdf_path}") : null;
    }
}
