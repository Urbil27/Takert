@extends('layouts.app')

@section('title', $establishment->name)

@section('content')
    @php($publicUrl = route('public.establishment', $establishment))

    <x-modal id="create-menu-modal" :title="__('New menu')">
        <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="mb-3">
                    <label for="menu-name" class="form-label">{{ __('Menu name:') }}</label>
                    <input id="menu-name" name="name" type="text" class="form-control" value="{{ old('name') }}" maxlength="255" required>
                </div>

                <div class="mb-3">
                    <label for="menu-icon" class="form-label">{{ __('Icon') }}</label>
                    <div class="d-flex align-items-center gap-3">
                        <select id="menu-icon" name="icon" class="form-select" data-icon-preview="#menu-icon-preview">
                            @foreach (\App\Enums\MenuIcon::cases() as $icon)
                                <option value="{{ $icon->value }}" data-image="{{ $icon->imageUrl() }}" @selected(old('icon') === $icon->value)>{{ $icon->label() }}</option>
                            @endforeach
                        </select>
                        <img id="menu-icon-preview" src="{{ \App\Enums\MenuIcon::Food->imageUrl() }}" alt="" class="menu-icon-preview">
                    </div>
                </div>

                <fieldset class="mb-3">
                    <legend class="form-label fs-6">{{ __('Menu format') }}</legend>
                    @foreach ([
                        \App\Enums\MenuType::Card->value => __('À la carte'),
                        \App\Enums\MenuType::SetMenu->value => __('Set menu format'),
                        \App\Enums\MenuType::Pdf->value => __('PDF menu'),
                    ] as $type => $label)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="type" id="menu-type-{{ $type }}" value="{{ $type }}" @checked(old('type', 'card') === $type)>
                            <label class="form-check-label" for="menu-type-{{ $type }}">{{ $label }}</label>
                        </div>
                    @endforeach
                </fieldset>

                <div class="mb-3" data-show-when="type=set_menu">
                    <label for="menu-price" class="form-label">{{ __('Set menu price') }}</label>
                    <input id="menu-price" name="price" type="number" step="0.01" min="0" class="form-control" value="{{ old('price') }}" required>
                </div>

                <div class="mb-3" data-show-when="type=pdf">
                    <label for="menu-pdf" class="form-label">{{ __('PDF file') }}</label>
                    <input id="menu-pdf" name="pdf" type="file" accept="application/pdf" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Create menu') }}</button>
            </div>
        </form>
    </x-modal>

    <x-modal id="qr-modal" :title="__('Your establishment\'s QR code')">
        <div class="modal-body">
            <p>{{ __('Scan this QR code to view the establishment\'s public menus:') }}</p>
            <div class="text-center p-4" id="establishment-qr">
                {!! \App\Support\QrCode::svg($publicUrl) !!}
            </div>
            <p class="text-center small"><a href="{{ $publicUrl }}" target="_blank" rel="noopener">{{ $publicUrl }}</a></p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">{{ __('Close') }}</button>
            <button type="button" class="btn btn-primary" data-print="#establishment-qr">{{ __('Print') }}</button>
        </div>
    </x-modal>

    <div class="menus-dashboard">
        <x-validation-errors data-open-modal="#create-menu-modal" />

        <header class="establishment-hero">
            <div class="establishment-hero-copy">
                <p class="dashboard-eyebrow"><span></span>{{ __('Establishment workspace') }}</p>
                <h1>{{ $establishment->name }}</h1>
                <p class="establishment-hero-description">{{ __('Manage your public presence and digital menus from one place.') }}</p>
                <div class="establishment-hero-meta">
                    <span><i class="fas fa-location-dot" aria-hidden="true"></i>{{ $establishment->address }}</span>
                    <a href="tel:{{ $establishment->phone }}"><i class="fas fa-phone" aria-hidden="true"></i>{{ $establishment->phone }}</a>
                </div>
            </div>
            <div class="dashboard-qr-card">
                <div>
                    <span class="dashboard-qr-label">{{ __('Your QR code') }}</span>
                    <p>{{ __('Ready to share') }}</p>
                </div>
                <button type="button" class="dashboard-qr-button" aria-label="{{ __('Get QR code') }}" title="{{ __('Get QR code') }}" data-bs-toggle="modal" data-bs-target="#qr-modal">
                    <i class="fas fa-qrcode" aria-hidden="true"></i>
                </button>
            </div>
        </header>

        <section class="dashboard-menus" aria-labelledby="menus-heading">
            <div class="dashboard-section-heading">
                <div>
                    <p class="dashboard-eyebrow">{{ __('Your digital menu collection') }}</p>
                    <h2 id="menus-heading">{{ __('Menus') }}</h2>
                    <p>{{ __('Add and organize the menus your customers can explore.') }}</p>
                </div>
                <div class="dashboard-menu-actions">
                    <span class="dashboard-menu-count">{{ $menus->count() }} {{ __('Menus') }}</span>
                    <button type="button" class="btn btn-primary dashboard-create-button" data-bs-toggle="modal" data-bs-target="#create-menu-modal">
                        <i class="fas fa-plus" aria-hidden="true"></i>{{ __('New menu') }}
                    </button>
                </div>
            </div>

            @if ($menus->isNotEmpty())
                <div class="dashboard-menu-grid">
                    @foreach ($menus as $menu)
                        <a href="{{ route('menus.edit', $menu) }}" class="dashboard-menu-card">
                            <span class="dashboard-menu-icon">
                                <img src="{{ $menu->icon->imageUrl() }}" alt="">
                            </span>
                            <span class="dashboard-menu-card-arrow"><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></span>
                            <span class="dashboard-menu-card-title">{{ $menu->name }}</span>
                            <span class="dashboard-menu-card-action">{{ __('Open menu editor') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="dashboard-empty-menus">
                    <span class="dashboard-empty-icon"><i class="fas fa-book-open" aria-hidden="true"></i></span>
                    <div>
                        <h3>{{ __('Your first menu starts here') }}</h3>
                        <p>{{ __('Create a digital menu and make it easy for customers to discover what you serve.') }}</p>
                    </div>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#create-menu-modal">
                        <i class="fas fa-plus" aria-hidden="true"></i>{{ __('Create your first menu') }}
                    </button>
                </div>
            @endif
        </section>

        <section class="dashboard-details" aria-label="{{ __('Establishment details') }}">
            <article class="dashboard-location-card">
                <div class="dashboard-card-heading">
                    <div>
                        <p class="dashboard-eyebrow">{{ __('Be easy to find') }}</p>
                        <h2>{{ __('Location') }}</h2>
                    </div>
                    @if ($establishment->hasLocation())
                        <a class="dashboard-icon-link" href="{{ route('establishment.location.edit') }}" aria-label="{{ __('Edit location') }}" title="{{ __('Edit location') }}">
                            <i class="fas fa-pen" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
                @if ($establishment->hasLocation())
                    @include('establishment.partials.map', ['establishment' => $establishment, 'class' => 'dashboard-location-map'])
                @else
                    <div class="dashboard-location-empty">
                        <span><i class="fas fa-map-location-dot" aria-hidden="true"></i></span>
                        <div>
                            <h3>{{ __('Add your location') }}</h3>
                            <p>{{ __('Show customers where to find your establishment.') }}</p>
                        </div>
                        <a href="{{ route('establishment.location.edit') }}" class="btn btn-outline-primary">{{ __('Add map') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    </div>
                @endif
            </article>

            <article class="dashboard-contact-card">
                <p class="dashboard-eyebrow">{{ __('The essentials') }}</p>
                <h2>{{ __('Contact details') }}</h2>
                <div class="dashboard-contact-item">
                    <span class="dashboard-contact-icon"><i class="fas fa-location-dot" aria-hidden="true"></i></span>
                    <div><span>{{ __('Address:') }}</span><p>{{ $establishment->address }}</p></div>
                </div>
                <div class="dashboard-contact-item">
                    <span class="dashboard-contact-icon"><i class="fas fa-phone" aria-hidden="true"></i></span>
                    <div><span>{{ __('Phone:') }}</span><a href="tel:{{ $establishment->phone }}">{{ $establishment->phone }}</a></div>
                </div>
            </article>
        </section>
    </div>
@endsection
