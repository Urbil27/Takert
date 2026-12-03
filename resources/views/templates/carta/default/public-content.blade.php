<div class="container menu-page">
    <header class="menu-page-header">
        <h1>{{ $carta->nombre }}</h1>
        @if($showMenuPrice && $carta->precioMenu !== null)
            <span class="menu-price">Menú · {{ $carta->precioMenu }}€</span>
        @endif
        @if($carta->topNotes)
            <div class="menu-note">{{ $carta->topNotes }}</div>
        @endif
    </header>

    @foreach($secciones as $seccion)
        <section class="menu-section">
            <h2>{{ $seccion['nombre'] }}</h2>

            @foreach($seccion['productos'] as $producto)
                @if($producto->activado)
                    <article class="menu-product">
                        <div class="menu-product-copy">
                            <h3>
                                {{ $producto->titulo }}
                                @if($producto->agotado)
                                    <span class="badge text-bg-secondary">Agotado</span>
                                @endif
                            </h3>
                            @if($producto->descripcion)
                                <p class="menu-product-description">{{ $producto->descripcion }}</p>
                            @endif

                            @php
                                $allergens = [
                                    ['altramuz', 'ALTRAMUZ.png', 'Altramuz'],
                                    ['apio', 'APIO.png', 'Apio'],
                                    ['cacahuetes', 'CACAHUETES.png', 'Cacahuetes'],
                                    ['cereales', 'CEREALES.png', 'Cereales'],
                                    ['crustaceo', 'CRUSTACEOS.png', 'Crustáceos'],
                                    ['frutosSecos', 'FRUTOS SECOS.png', 'Frutos secos'],
                                    ['huevos', 'HUEVOS.png', 'Huevos'],
                                    ['lacteos', 'LACTEOS.png', 'Lácteos'],
                                    ['moluscos', 'MOLUSCOS.png', 'Moluscos'],
                                    ['mostaza', 'MOSTAZA.png', 'Mostaza'],
                                    ['sesamo', 'SESAMO.png', 'Sésamo'],
                                    ['soja', 'SOJA.png', 'Soja'],
                                    ['sulfitos', 'SULFITOS.png', 'Sulfitos'],
                                    ['pescado', 'PESCADO.png', 'Pescado'],
                                ];
                                $productAllergens = array_filter($allergens, fn ($allergen) => $producto->{$allergen[0]});
                            @endphp

                            @if($productAllergens)
                                <div class="menu-allergen-list" aria-label="Alérgenos">
                                    <span class="menu-allergen-label">Información de alérgenos</span>
                                    @foreach($productAllergens as [$property, $image, $label])
                                        <img src="{{ asset('img/alergenos/'.$image) }}" alt="{{ $label }}" title="{{ $label }}" loading="lazy">
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        @if(!$showMenuPrice && $producto->precio !== null)
                            <div class="menu-product-price">{{ $producto->precio }}€</div>
                        @endif

                        @if($producto->imagen)
                            <img class="menu-product-image" src="{{ asset('storage/'.$producto->imagen) }}" alt="{{ $producto->titulo }}" loading="lazy">
                        @endif
                    </article>
                @endif
            @endforeach
        </section>
    @endforeach

    @if($carta->bottomNotes)
        <div class="menu-note mb-4">{{ $carta->bottomNotes }}</div>
    @endif
</div>
