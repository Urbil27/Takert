<?php

namespace App\Http\Controllers;

use App\Enums\MenuType;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Allergen;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function store(StoreMenuRequest $request): RedirectResponse
    {
        $establishment = $request->user()->establishment ?? abort(404);
        $type = $request->enum('type', MenuType::class);

        $menu = $establishment->menus()->create([
            'name' => $request->validated('name'),
            'icon' => $request->validated('icon'),
            'type' => $type,
            'price' => $type === MenuType::SetMenu ? $request->validated('price') : null,
            'pdf_path' => $type === MenuType::Pdf ? $request->file('pdf')->store('pdf', 'public') : null,
        ]);

        return to_route('menus.edit', $menu);
    }

    public function edit(Menu $menu): View
    {
        $menu->load('sections.products.allergens');

        return view('menus.edit', [
            'menu' => $menu,
            'allergens' => $menu->isPdf() ? collect() : Allergen::orderBy('id')->get(),
        ]);
    }

    public function update(UpdateMenuRequest $request, Menu $menu): RedirectResponse
    {
        $menu->update($request->validated());

        return to_route('menus.edit', $menu);
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        DB::transaction(fn () => $menu->delete());

        return to_route('establishment.show');
    }
}
