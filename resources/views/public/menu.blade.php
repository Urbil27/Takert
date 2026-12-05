@extends('layouts.app')

@section('title', $menu->name)
@section('mainClass', 'menu-main')

@section('content')
    <div class="container menu-page">
        <header class="menu-page-header">
            <h1>{{ $menu->name }}</h1>
            @if ($menu->isSetMenu() && $menu->price !== null)
                <span class="menu-price">{{ __('Set menu') }} · {{ $menu->price }}€</span>
            @endif
            @if ($menu->header_note)
                <div class="menu-note">{{ $menu->header_note }}</div>
            @endif
        </header>

        @foreach ($menu->sections as $section)
            <section class="menu-section">
                <h2>{{ $section->name }}</h2>

                @foreach ($section->products as $product)
                    <article class="menu-product">
                        <div class="menu-product-copy">
                            <h3>
                                {{ $product->name }}
                                @if ($product->is_sold_out)
                                    <span class="badge text-bg-secondary">{{ __('Sold out') }}</span>
                                @endif
                            </h3>
                            @if ($product->description)
                                <p class="menu-product-description">{{ $product->description }}</p>
                            @endif

                            @if ($product->allergens->isNotEmpty())
                                <div class="menu-allergen-list" aria-label="{{ __('Allergens') }}">
                                    <span class="menu-allergen-label">{{ __('Allergen information') }}</span>
                                    @foreach ($product->allergens as $allergen)
                                        <img src="{{ $allergen->imageUrl() }}" alt="{{ $allergen->label() }}" title="{{ $allergen->label() }}" loading="lazy">
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        @if (! $menu->isSetMenu() && $product->price !== null)
                            <div class="menu-product-price">{{ $product->price }}€</div>
                        @endif

                        @if ($product->image_path)
                            <img class="menu-product-image" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
                        @endif
                    </article>
                @endforeach
            </section>
        @endforeach

        @if ($menu->footer_note)
            <div class="menu-note mb-4">{{ $menu->footer_note }}</div>
        @endif
    </div>
@endsection
