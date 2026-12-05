<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Replaces the fourteen boolean allergen columns on `products` with an
 * `allergens` catalogue and an `allergen_product` pivot table.
 */
return new class extends Migration
{
    private const ALLERGENS = [
        'celery', 'cereals', 'crustaceans', 'dairy', 'eggs', 'fish', 'lupin',
        'molluscs', 'mustard', 'peanuts', 'sesame', 'soy', 'sulphites', 'tree_nuts',
    ];

    public function up(): void
    {
        Schema::create('allergens', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
        });

        Schema::create('allergen_product', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('allergen_id')->constrained()->cascadeOnDelete();
            $table->primary(['product_id', 'allergen_id']);
        });

        DB::table('allergens')->insert(array_map(fn (string $code) => ['code' => $code], self::ALLERGENS));

        $allergenIds = DB::table('allergens')->pluck('id', 'code');

        foreach ($allergenIds as $code => $allergenId) {
            DB::table('allergen_product')->insertUsing(
                ['product_id', 'allergen_id'],
                DB::table('products')->where($code, true)->select('id', DB::raw((int) $allergenId)),
            );
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(self::ALLERGENS);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach (self::ALLERGENS as $code) {
                $table->boolean($code)->default(false);
            }
        });

        $pairs = DB::table('allergen_product')
            ->join('allergens', 'allergens.id', '=', 'allergen_product.allergen_id')
            ->get(['allergen_product.product_id', 'allergens.code']);

        foreach ($pairs as $pair) {
            DB::table('products')->where('id', $pair->product_id)->update([$pair->code => true]);
        }

        Schema::dropIfExists('allergen_product');
        Schema::dropIfExists('allergens');
    }
};
