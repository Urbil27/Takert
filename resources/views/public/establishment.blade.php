@extends('layouts.app')

@section('title', $establishment->name)

@section('content')
    <div class="container public-establishment">
        <header class="page-heading">
            <h1>{{ $establishment->name }}</h1>
            <p>
                <i class="fas fa-location-dot" aria-hidden="true"></i> {{ $establishment->address }}
                · <a href="tel:{{ $establishment->phone }}"><i class="fas fa-phone" aria-hidden="true"></i> {{ $establishment->phone }}</a>
            </p>
        </header>

        @if ($establishment->hasLocation())
            @include('establishment.partials.map', ['class' => 'public-establishment-map mb-4'])
        @endif

        <h2 class="h4">{{ __('Menus') }}</h2>
        <div class="tile-grid">
            @forelse ($menus as $menu)
                <a href="{{ route('public.menu', [$establishment, $menu]) }}" class="tile">
                    <img src="{{ $menu->icon->imageUrl() }}" alt="">
                    <span>{{ $menu->name }}</span>
                </a>
            @empty
                <p class="text-secondary">{{ __('This establishment has not published any menus yet.') }}</p>
            @endforelse
        </div>
    </div>
@endsection
