<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchEstablishmentsRequest;
use App\Models\Establishment;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(SearchEstablishmentsRequest $request): View
    {
        return view('public.search-results', [
            'establishments' => Establishment::query()
                ->where('province_id', $request->integer('province_id'))
                ->where('municipality_id', $request->integer('municipality_id'))
                ->orderBy('name')
                ->get(),
        ]);
    }
}
