@extends('layouts.app')

@section('mainClass', 'home-main')

@section('content')
    <section class="home-page">
        <div class="container">
            <header class="home-heading">
                <h1>{{ __('Public menus') }}</h1>
                <p>{{ __('Find menus published on Takert by location.') }}</p>
            </header>

            <form action="{{ route('search') }}" method="GET" class="home-search-form">
                <x-province-select />
                <button class="btn btn-primary" type="submit">
                    {{ __('Search') }} <i class="fas fa-search ms-2" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </section>
@endsection
