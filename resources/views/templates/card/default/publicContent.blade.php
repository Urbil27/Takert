<div class="container menu-page">
    <header class="menu-page-header">
        <h1>{{ $menu->name }}</h1>
        @if($showMenuPrice && $menu->menu_price !== null)
            <span class="menu-price">{{ __('Set menu') }} · {{ $menu->menu_price }}€</span>
        @endif
        @if($menu->top_notes)
            <div class="menu-note">{{ $menu->top_notes }}</div>
        @endif
    </header>

    @foreach($sections as $section)
        <section class="menu-section">
            <h2>{{ $section['name'] }}</h2>

            @foreach($section['products'] as $product)
                @if($product->is_active)
                    <article class="menu-product">
                        <div class="menu-product-copy">
                            <h3>
                                {{ $product->title }}
                                @if($product->is_sold_out)
                                    <span class="badge text-bg-secondary">{{ __('Sold out') }}</span>
                                @endif
                            </h3>
                            @if($product->description)
                                <p class="menu-product-description">{{ $product->description }}</p>
                            @endif

                            @php
                                $allergens = [
                                    ['lupin', 'ALTRAMUZ.png', 'Lupin'],
                                    ['celery', 'APIO.png', 'Celery'],
                                    ['peanuts', 'CACAHUETES.png', 'Peanuts'],
                                    ['cereals', 'CEREALES.png', 'Cereals containing gluten'],
                                    ['crustaceans', 'CRUSTACEOS.png', 'Crustaceans'],
                                    ['tree_nuts', 'FRUTOS SECOS.png', 'Tree nuts'],
                                    ['eggs', 'HUEVOS.png', 'Eggs'],
                                    ['dairy', 'LACTEOS.png', 'Dairy'],
                                    ['molluscs', 'MOLUSCOS.png', 'Molluscs'],
                                    ['mustard', 'MOSTAZA.png', 'Mustard'],
                                    ['sesame', 'SESAMO.png', 'Sesame'],
                                    ['soy', 'SOJA.png', 'Soy'],
                                    ['sulphites', 'SULFITOS.png', 'Sulphites'],
                                    ['fish', 'PESCADO.png', 'Fish'],
                                ];
                                $productAllergens = array_filter($allergens, fn ($allergen) => $product->{$allergen[0]});
                            @endphp

                            @if($productAllergens)
                                <div class="menu-allergen-list" aria-label="{{ __('Allergens') }}">
                                    <span class="menu-allergen-label">{{ __('Allergen information') }}</span>
                                    @foreach($productAllergens as [$property, $image, $label])
                                        <img src="{{ asset('img/alergenos/'.$image) }}" alt="{{ __($label) }}" title="{{ __($label) }}" loading="lazy">
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        @if(!$showMenuPrice && $product->price !== null)
                            <div class="menu-product-price">{{ $product->price }}€</div>
                        @endif

                        @if($product->image)
                            <img class="menu-product-image" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->title }}" loading="lazy">
                        @endif
                    </article>
                @endif
            @endforeach
        </section>
    @endforeach

    @if($menu->bottom_notes)
        <div class="menu-note mb-4">{{ $menu->bottom_notes }}</div>
    @endif
</div>
