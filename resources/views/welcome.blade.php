@extends('layouts.app')

@section('mainClass', 'home-main')

@section('imports')
    <script defer src="https://cdn.jsdelivr.net/npm/pselect.js@4.0.1/dist/pselect.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const province = document.getElementById('ps-prov');
            const municipality = document.getElementById('ps-mun');

            if (province && municipality && typeof Pselect !== 'undefined') {
                new Pselect().create(province, municipality);
            }
        });
    </script>
@endsection

@section('content')
    <section class="home-page">
        <div class="container">
            <header class="home-heading">
                <h1>{{ __('Public menus') }}</h1>
                <p>{{ __('Find menus published on Takert by location.') }}</p>
            </header>

            <form action="/search" method="POST" class="home-search-form">
                @csrf
                <div>
                    <label class="form-label" for="ps-prov">{{ __('Province') }}</label>
                    <select name="province_id" id="ps-prov" class="form-select" aria-label="{{ __('Province') }}"></select>
                </div>
                <div>
                    <label class="form-label" for="ps-mun">{{ __('City') }}</label>
                    <select name="municipality_id" id="ps-mun" class="form-select" aria-label="{{ __('City') }}"></select>
                </div>
                <button class="btn btn-primary" type="submit">
                    {{ __('Search') }} <i class="fas fa-search ms-2" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </section>
@endsection
