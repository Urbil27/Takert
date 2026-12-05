<?php

namespace App\Http\Controllers;

use App\Http\Requests\SectionRequest;
use App\Models\Menu;
use App\Models\Section;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class SectionController extends Controller
{
    public function store(SectionRequest $request, Menu $menu): RedirectResponse
    {
        $menu->sections()->create($request->validated());

        return to_route('menus.edit', $menu);
    }

    public function update(SectionRequest $request, Section $section): RedirectResponse
    {
        $section->update($request->validated());

        return to_route('menus.edit', $section->menu_id);
    }

    public function destroy(Section $section): RedirectResponse
    {
        DB::transaction(fn () => $section->delete());

        return to_route('menus.edit', $section->menu_id);
    }
}
