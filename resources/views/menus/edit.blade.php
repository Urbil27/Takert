@extends('layouts.app')

@section('title', $menu->name)

@section('content')
    @include('menus.partials.settings-modal')

    <div class="container carta-editor-shell">
        <x-validation-errors />

        <header class="carta-editor-toolbar">
            <div>
                <a class="carta-editor-back" href="{{ route('establishment.show') }}"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ __('Back') }}</a>
                <h1>{{ $menu->name }}</h1>
                @if ($menu->isSetMenu() && $menu->price !== null)
                    <span class="menu-price">{{ __('Set menu') }} · {{ $menu->price }}€</span>
                @endif
            </div>
            <div class="carta-editor-toolbar-actions">
                <span @class(['carta-editor-status', 'is-hidden' => ! $menu->is_published])>
                    <i class="fas fa-circle" aria-hidden="true"></i> {{ $menu->is_published ? __('Published') : __('Hidden menu') }}
                </span>
                <a class="btn carta-editor-preview" href="{{ route('public.menu', [$menu->establishment_id, $menu]) }}" target="_blank" rel="noopener">
                    <i class="fas fa-eye" aria-hidden="true"></i><span>{{ __('Preview') }}</span>
                </a>
                <button class="btn carta-editor-settings" type="button" data-bs-toggle="modal" data-bs-target="#menu-settings-modal">
                    <i class="fas fa-sliders" aria-hidden="true"></i><span>{{ __('Settings') }}</span>
                </button>
            </div>
        </header>

        @if ($menu->isPdf())
            <iframe class="document-frame" title="{{ __('Menu') }} {{ $menu->name }}" src="{{ $menu->pdfUrl() }}"></iframe>
        @else
            <x-modal id="new-section-modal" :title="__('Create section')">
                <form method="POST" action="{{ route('sections.store', $menu) }}">
                    @csrf
                    <div class="modal-body">
                        <label for="new-section-name" class="form-label">{{ __('Name') }}</label>
                        <input id="new-section-name" name="name" type="text" class="form-control" placeholder="{{ __('Section name') }}" maxlength="255" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('Create') }}</button>
                    </div>
                </form>
            </x-modal>

            @foreach ($menu->sections as $section)
                @include('menus.partials.section-modals')
            @endforeach

            <div class="carta-editor-layout">
                <aside class="carta-editor-sidebar">
                    <p class="carta-editor-eyebrow">{{ __('Structure') }}</p>
                    @foreach ($menu->sections as $section)
                        <button class="carta-editor-nav-item" type="button" data-bs-toggle="modal" data-bs-target="#section-{{ $section->id }}-modal">
                            <span>{{ mb_substr($section->name, 0, 1) }}</span>
                            <strong>{{ $section->name }}</strong>
                            <em>{{ $section->products->count() }}</em>
                        </button>
                    @endforeach
                    <button class="carta-editor-add-section" type="button" data-bs-toggle="modal" data-bs-target="#new-section-modal">
                        <i class="fas fa-plus" aria-hidden="true"></i> {{ __('New section') }}
                    </button>
                </aside>

                <div class="carta-editor-content">
                    @include('menus.partials.note', ['field' => 'header_note', 'label' => __('Header note'), 'addLabel' => __('Add header note')])

                    @foreach ($menu->sections as $section)
                        <section class="carta-editor-section">
                            <header>
                                <div><span>{{ __('Section') }}</span><h2>{{ $section->name }}</h2></div>
                                <button type="button" data-bs-toggle="modal" data-bs-target="#section-{{ $section->id }}-modal">
                                    <i class="fas fa-pen" aria-hidden="true"></i><span>{{ __('Edit') }}</span>
                                </button>
                            </header>
                            <div class="carta-editor-products">
                                @foreach ($section->products as $product)
                                    <article @class(['carta-editor-product', 'is-hidden' => ! $product->is_visible, 'is-sold-out' => $product->is_visible && $product->is_sold_out])>
                                        @if ($product->image_path)
                                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                                        @else
                                            <div class="carta-editor-product-placeholder"><i class="fas fa-utensils" aria-hidden="true"></i></div>
                                        @endif
                                        <div class="carta-editor-product-copy">
                                            <div class="carta-editor-product-name">
                                                <h3>{{ $product->name }}</h3>
                                                @if (! $product->is_visible)
                                                    <span>{{ __('Hidden') }}</span>
                                                @elseif ($product->is_sold_out)
                                                    <span>{{ __('Sold out') }}</span>
                                                @endif
                                            </div>
                                            @if ($product->description)
                                                <p>{{ $product->description }}</p>
                                            @endif
                                        </div>
                                        @if (! $menu->isSetMenu() && $product->price !== null)
                                            <strong class="carta-editor-product-price">{{ $product->price }}€</strong>
                                        @endif
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#product-{{ $product->id }}-modal" aria-label="{{ __('Edit') }} {{ $product->name }}">
                                            <i class="fas fa-ellipsis" aria-hidden="true"></i>
                                        </button>
                                    </article>
                                @endforeach
                                <button class="carta-editor-add-product" type="button" data-bs-toggle="modal" data-bs-target="#section-{{ $section->id }}-new-product-modal">
                                    <i class="fas fa-plus" aria-hidden="true"></i><span>{{ __('Add product') }}</span>
                                </button>
                            </div>
                        </section>
                    @endforeach

                    @include('menus.partials.note', ['field' => 'footer_note', 'label' => __('Footer note'), 'addLabel' => __('Add footer note')])
                </div>
            </div>
        @endif
    </div>
@endsection
