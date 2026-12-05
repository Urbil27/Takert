<?php

namespace App\Http\Controllers;

use App\Models\Establishment;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pages customers reach through the establishment's QR code.
 */
class PublicMenuController extends Controller
{
    public function index(Establishment $establishment): View
    {
        return view('public.establishment', [
            'establishment' => $establishment,
            'menus' => $establishment->menus()->published()->oldest()->get(),
        ]);
    }

    public function show(Request $request, Establishment $establishment, Menu $menu): View
    {
        // Owners may preview a menu before publishing it.
        abort_unless($menu->is_published || $request->user()?->can('manage', $menu), 404);

        if ($menu->isPdf()) {
            return view('public.pdf', ['menu' => $menu]);
        }

        $menu->load(['sections.products' => fn ($query) => $query->visible()->with('allergens')]);

        return view('public.menu', ['menu' => $menu]);
    }
}
