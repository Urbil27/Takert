@extends('layouts.app')

@section('title', __('Establishments'))

@section('content')
    <div class="container">
        <header class="page-heading">
            <h1>{{ __('Establishments') }}</h1>
        </header>

        <div class="tile-grid">
            @forelse ($establishments as $establishment)
                <a href="{{ route('public.establishment', $establishment) }}" class="tile">
                    <img src="{{ asset('img/establishment.png') }}" alt="">
                    <span>{{ $establishment->name }}</span>
                </a>
            @empty
                <p class="text-secondary">{{ __('No establishments found in this location.') }}</p>
            @endforelse
        </div>
    </div>
@endsection
