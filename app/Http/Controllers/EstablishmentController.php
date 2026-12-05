<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEstablishmentRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Establishment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Each account owns at most one establishment, so these routes act on the
 * signed-in user's establishment and never take an id.
 */
class EstablishmentController extends Controller
{
    public function show(Request $request): View
    {
        $establishment = $request->user()->establishment;

        if (! $establishment) {
            return view('establishment.create');
        }

        return view('establishment.dashboard', [
            'establishment' => $establishment,
            'menus' => $establishment->menus()->oldest()->get(),
        ]);
    }

    public function store(StoreEstablishmentRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->establishment()->exists()) {
            return to_route('establishment.show')
                ->with('status', __('Your account already has an establishment assigned.'));
        }

        $user->establishment()->create($request->validated());

        return to_route('establishment.show');
    }

    public function editLocation(Request $request): View
    {
        return view('establishment.location', [
            'establishment' => $this->ownEstablishment($request),
        ]);
    }

    public function updateLocation(UpdateLocationRequest $request): RedirectResponse
    {
        $this->ownEstablishment($request)->update($request->validated());

        return to_route('establishment.show');
    }

    private function ownEstablishment(Request $request): Establishment
    {
        return $request->user()->establishment ?? abort(404);
    }
}
