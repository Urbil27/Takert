<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Requests\UpdateProductStatusRequest;
use App\Models\Product;
use App\Models\Section;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function store(ProductRequest $request, Section $section): RedirectResponse
    {
        $product = $section->products()->create([
            ...$request->safe()->only(['name', 'description', 'price']),
            'image_path' => $request->file('image')?->store('products', 'public'),
        ]);
        $product->allergens()->sync($request->validated('allergens', []));

        return to_route('menus.edit', $section->menu_id);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->fill($request->safe()->only(['name', 'description', 'price']));

        if ($request->hasFile('image')) {
            $previousImage = $product->image_path;
            $product->image_path = $request->file('image')->store('products', 'public');
        }

        $product->save();
        $product->allergens()->sync($request->validated('allergens', []));

        if (isset($previousImage)) {
            Storage::disk('public')->delete($previousImage);
        }

        return to_route('menus.edit', $product->section->menu_id);
    }

    public function updateStatus(UpdateProductStatusRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return to_route('menus.edit', $product->section->menu_id);
    }

    public function destroy(Product $product): RedirectResponse
    {
        $menuId = $product->section->menu_id;
        $product->delete();

        return to_route('menus.edit', $menuId);
    }
}
