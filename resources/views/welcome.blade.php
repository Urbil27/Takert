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
                <h1>Cartas públicas</h1>
                <p>Busca cartas publicadas en Takert por ubicación.</p>
            </header>

            <form action="/find" method="POST" class="home-search-form">
                @csrf
                <div>
                    <label class="form-label" for="ps-prov">Provincia</label>
                    <select name="provincia" id="ps-prov" class="form-select" aria-label="Provincia"></select>
                </div>
                <div>
                    <label class="form-label" for="ps-mun">Municipio</label>
                    <select name="municipio" id="ps-mun" class="form-select" aria-label="Municipio"></select>
                </div>
                <button class="btn btn-primary" type="submit">
                    Buscar <i class="fas fa-search ms-2" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </section>
@endsection
