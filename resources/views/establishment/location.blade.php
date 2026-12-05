@extends('layouts.app')

@section('title', __('Location'))

@section('content')
    <div class="container">
        <header class="page-heading">
            <h1>{{ __('Location') }}</h1>
            <p>{{ __('Click on the map to place your establishment.') }}</p>
        </header>

        <x-validation-errors />

        <form action="{{ route('establishment.location.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Defaults to the centre of Madrid until a location is saved. --}}
            <div class="location-picker"
                 data-map
                 data-map-picker
                 data-latitude="{{ $establishment->latitude ?? 40.4165 }}"
                 data-longitude="{{ $establishment->longitude ?? -3.70256 }}"
                 data-zoom="{{ $establishment->hasLocation() ? 17 : 10 }}"></div>

            <input type="hidden" name="latitude" value="{{ old('latitude', $establishment->latitude) }}" data-map-latitude>
            <input type="hidden" name="longitude" value="{{ old('longitude', $establishment->longitude) }}" data-map-longitude>

            <div class="d-flex gap-2 pt-4">
                <a class="btn btn-outline-primary" href="{{ route('establishment.show') }}">{{ __('Cancel') }}</a>
                <button type="submit" class="btn btn-primary">{{ __('Save location') }}</button>
            </div>
        </form>
    </div>
@endsection
