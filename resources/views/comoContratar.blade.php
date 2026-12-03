@extends('layouts.app')
@section('mainClass', 'workspace-main')

@section('content')
<div class="container">
    <header class="page-heading">
        <h1>Guía de uso</h1>
        <p class="text-secondary">Pasos para crear y publicar una carta digital en Takert.</p>
    </header>

    <div class="row g-4">
        <div class="col-md-4">
            <article class="feature-card onboarding-step">
                <span class="step-number">01</span>
                <h2>Crea tu cuenta</h2>
                <p>Regístrate para acceder a las herramientas de gestión de tus cartas.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="feature-card onboarding-step">
                <span class="step-number">02</span>
                <h2>Añade tu establecimiento</h2>
                <p>Introduce los datos del establecimiento y, si quieres, añade su ubicación en el mapa.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="feature-card onboarding-step">
                <span class="step-number">03</span>
                <h2>Publica y comparte</h2>
                <p>Organiza productos y secciones, publica tu carta y comparte el código QR con tus clientes.</p>
            </article>
        </div>
    </div>

</div>
@endsection