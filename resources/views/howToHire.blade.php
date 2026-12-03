@extends('layouts.app')
@section('mainClass', 'workspace-main')

@section('content')
<div class="container">
    <header class="page-heading">
        <h1>{{ __('User guide') }}</h1>
        <p class="text-secondary">{{ __('Steps to create and publish a digital menu on Takert.') }}</p>
    </header>

    <div class="row g-4">
        <div class="col-md-4">
            <article class="feature-card onboarding-step">
                <span class="step-number">01</span>
                <h2>{{ __('Create your account') }}</h2>
                <p>{{ __('Sign up to access the tools for managing your menus.') }}</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="feature-card onboarding-step">
                <span class="step-number">02</span>
                <h2>{{ __('Add your establishment') }}</h2>
                <p>{{ __('Enter your establishment details and, if you like, add its location on the map.') }}</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="feature-card onboarding-step">
                <span class="step-number">03</span>
                <h2>{{ __('Publish and share') }}</h2>
                <p>{{ __('Organize products and sections, publish your menu, and share its QR code with your customers.') }}</p>
            </article>
        </div>
    </div>

</div>
@endsection