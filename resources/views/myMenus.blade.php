@extends('layouts.app')

@section('mainClass', 'workspace-main')
@section('imports')
    <script>

        function showPDFInput() {
            var pdfContainer = document.getElementById('cartaPDF')
            var pdfCheckbox = document.getElementById('customSwitches');
            var div = document.createElement('div');
            div.setAttribute('class', 'ms-3 me-3 mt-3');
            var input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('class', 'form-control');
            input.setAttribute('name', 'pdf_file');
            div.appendChild(input);


            if (pdfCheckbox.checked) {
                pdfContainer.appendChild(div);
            } else {
                while (pdfContainer.firstChild) {
                    pdfContainer.removeChild(pdfContainer.lastChild);
                }
            }
        }


    </script>
    <script language="Javascript">
        function printSelection(elementName) {
            var printElement = document.getElementById(elementName);
            var printWindow = window.open(' ', 'popimpr');
            printWindow.document.write(printElement.innerHTML);
            printWindow.document.close();
            printWindow.print();
            printWindow.close();
        }
    </script>

    </script>
    <style>
        #iconoSelect {
            margin-top: 50px;

        }

        @media (max-width: 1191px) {
            #iconoSelect {
                margin-top: 0px;

            }
        }
    </style>
    <style>
        #mapid {
            height: 270px;
            min-height: 270px;
            overflow: hidden;
            border-radius: 1rem;
        }

        #createmap {
            height: 500px;
        }
    </style>
    @if($establishment->latitude != null && $establishment->longitude != null)
        <script>
            var latitude = {{$establishment->latitude}};
            var longitude = {{$establishment->longitude}};
            var map;
            var marker;
            window.addEventListener('load', function () {
                map = L.map('mapid').setView([latitude, longitude], 17);
                L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                    maxZoom: 20,
                    subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                }).addTo(map);
                marker = new L.Marker([latitude, longitude]);
                marker.addTo(map);
            });
        </script>
    @endif
@endsection
@section('content')
    <!-- Modal crear carta -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">

        <script>
            function mostrarPrecio() {
                var checkbox = document.getElementById('customSwitch1');
                var labelCampoPrecio = document.createElement('label');
                labelCampoPrecio.appendChild(document.createTextNode(@json(__('Set menu price'))))
                var campoPrecio = document.createElement('input');
                labelCampoPrecio.setAttribute("class", "ms-3");
                campoPrecio.setAttribute("type", "number");
                campoPrecio.setAttribute("step", "0.01");
                campoPrecio.setAttribute("name", "menu_price");
                campoPrecio.setAttribute("class", "col-10 ms-3 form-control");
                var precioMenu = document.getElementById("menu_price");

                if (checkbox.checked) {
                    precioMenu.appendChild(labelCampoPrecio);
                    precioMenu.appendChild(campoPrecio);

                } else {
                    while (precioMenu.firstChild) {
                        precioMenu.removeChild(precioMenu.lastChild);
                    }
                }
            }

            function validateMenuName() {
                let name = document.getElementById("nombreCarta").value.split(',');
                let nameRegex = RegExp(/[A-z]{1,40}/g);
                let validName = nameRegex.test(name);
                return validName;
            }

            function validateMenuForm() {
                let errorMsg = '';
                let form = document.getElementById("formCreateCarta");
                let priceCheckBox = document.getElementById('customSwitch1');
                let pdfCheckBox = document.getElementById('customSwitches');
                if(pdfCheckBox.checked) {
                    let dataInput = document.getElementsByName('pdf_file');
                    if(
                        dataInput !== undefined &&
                        dataInput !== null &&
                        dataInput[0] !== undefined &&
                        dataInput[0].value === ''
                    ) {
                        errorMsg += @json(__('Please add a menu in PDF format.')) + '\n';
                    }
                }
                if(priceCheckBox.checked) {
                    let campoPrecio = document.createElement('input');
                    if(campoPrecio.value === ''){
                        errorMsg += @json(__('Please enter a valid price.')) + '\n';
                    }
                }
                if(!validateMenuName()){
                    errorMsg += @json(__('Please enter a valid menu name.'));
                }
                if(errorMsg === ''){
                    form.submit();
                    return;
                }
                alert(errorMsg);
            }
        </script>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('New menu') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <form action="{{route('createMenu')}}" method="post" id="formCreateCarta" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="{{$establishment->id}}" name="establishment_id">

                    <div class="modal-body container">
                        <div class="row">
                            <label for="nombreCarta" class="col-10">{{ __('Menu name:') }}</label>
                        </div>
                        <div class="row">
                            <input class="col-10 ms-3 form-control" id="nombreCarta" name="name" type="text">
                        </div>
                        <div class="row mt-2">
                            <label class="col-xl-12" for="iconoSelect">{{ __('Icon') }}</label>
                        </div>
                        <div class="row">
                            <select name="icon" class="col-xl-6 col-sm-10 ms-3 form-control" id="iconoSelect">
                                <option value="1">{{ __('Food') }}</option>
                                <option value="2">{{ __('Wine') }}</option>
                                <option value="3">{{ __('Dessert') }}</option>
                            </select>
                            <img src="/img/iconos_cartas/1.png" class="col-4" id="icon" alt="prueba">
                        </div>

                        <div class="row">
                            <!-- Default switch -->
                            <div class="form-check form-switch ms-3 mt-2">
                                <input type="checkbox" onchange="showPDFInput()" onload="showPDFInput()"  class="form-check-input"
                                       name="is_pdf" id="customSwitches">
                                <label class="form-check-label" for="customSwitches">{{ __('PDF menu') }}</label>
                            </div>
                        </div>
                        <div class="row" id="cartaPDF">

                        </div>
                        <div class="row">

                            <div class="form-check form-switch ms-3 mt-2">
                                <input type="checkbox" onchange="mostrarPrecio()" name="is_menu"
                                       class="form-check-input" id="customSwitch1">
                                <label class="form-check-label" for="customSwitch1">{{ __('Set menu format') }}</label>
                            </div>

                        </div>
                        <div class="row" id="menu_price">
                        </div>
                        <script>
                            var icon = document.getElementById("icon");
                            var iconSelect = document.getElementById("iconoSelect");
                            showPDFInput();
                            mostrarPrecio();
                            function loadCartaIcon() {
                                icon.setAttribute("src", "/img/iconos_cartas/" + iconSelect.selectedOptions[0].value + ".png");
                            }

                            if(parseInt(iconSelect.value) !== -1){
                                loadCartaIcon();
                            }
                            iconSelect.addEventListener("change", () => {
                                loadCartaIcon();
                            });
                        </script>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="button" onclick="validateMenuForm()" class="btn btn-goodYellow">{{ __('Create') }} {{ __('menu') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal QR -->
    <div class="modal fade" id="QRModal" tabindex="-1" role="dialog" aria-labelledby="QRModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="QRModalLabel">{{ __('Your establishment\'s QR code') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body ">
                    <p>{{ __('Scan this QR code to view the establishment\'s public menus:') }}</p>
                    <div class="text-center">
                        <div class="" style="padding: 50px;">
                            <div id="CodigoQR">
                                @php
                                    $qrCode = (new \Endroid\QrCode\Builder\Builder(
                                        writer: new \Endroid\QrCode\Writer\SvgWriter(),
                                        data: url('/establishments/'.$establishment->id),
                                        size: 300,
                                    ))->build();
                                @endphp
                                {!! $qrCode->getString() !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}</button>
                    <a href="javascript:printSelection('CodigoQR')">
                        <button class="btn btn-goodYellow">{{ __('Print') }}</button>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="menus-dashboard">
        @if (session('status'))
            <div class="alert alert-info" role="status">{{ session('status') }}</div>
        @endif

        <header class="establishment-hero">
            <div class="establishment-hero-copy">
                <p class="dashboard-eyebrow"><span></span>{{ __('Establishment workspace') }}</p>
                <h1>{{$establishment->name}}</h1>
                <p class="establishment-hero-description">{{ __('Manage your public presence and digital menus from one place.') }}</p>
                <div class="establishment-hero-meta">
                    @if($establishment->address != null)
                        <span><i class="fas fa-location-dot" aria-hidden="true"></i>{{$establishment->address}}</span>
                    @endif
                    @if($establishment->phone != null)
                        <a href="tel:{{$establishment->phone}}"><i class="fas fa-phone" aria-hidden="true"></i>{{$establishment->phone}}</a>
                    @endif
                </div>
            </div>
            <div class="dashboard-qr-card">
                <div>
                    <span class="dashboard-qr-label">{{ __('Your QR code') }}</span>
                    <p>{{ __('Ready to share') }}</p>
                </div>
                <button type="button" class="dashboard-qr-button" aria-label="{{ __('Get QR code') }}" title="{{ __('Get QR code') }}" data-bs-toggle="modal" data-bs-target="#QRModal">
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
                    <button type="button" class="btn btn-goodYellow dashboard-create-button" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class="fas fa-plus" aria-hidden="true"></i>{{ __('New menu') }}
                    </button>
                </div>
            </div>

            @if($menus->isNotEmpty())
                <div class="dashboard-menu-grid">
                    @foreach($menus as $menu)
                        <a href="/my-establishments/{{$establishment->id}}/{{$menu->id}}" class="dashboard-menu-card">
                            <span class="dashboard-menu-icon">
                                <img src="/img/iconos_cartas/{{$menu->icon}}.png" alt="">
                            </span>
                            <span class="dashboard-menu-card-arrow"><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></span>
                            <span class="dashboard-menu-card-title">{{$menu->name}}</span>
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
                    <button type="button" class="btn btn-goodYellow" data-bs-toggle="modal" data-bs-target="#exampleModal">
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
                    @if($establishment->latitude != null && $establishment->longitude != null)
                        <a class="dashboard-icon-link" href="/my-establishments/{{$establishment->id}}/add-map" aria-label="{{ __('Edit location') }}" title="{{ __('Edit location') }}">
                            <i class="fas fa-pen" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
                @if($establishment->latitude != null && $establishment->longitude != null)
                    <div id="mapid" class="dashboard-location-map"></div>
                @else
                    <div class="dashboard-location-empty">
                        <span><i class="fas fa-map-location-dot" aria-hidden="true"></i></span>
                        <div>
                            <h3>{{ __('Add your location') }}</h3>
                            <p>{{ __('Show customers where to find your establishment.') }}</p>
                        </div>
                        <a href="/my-establishments/{{$establishment->id}}/add-map" class="btn btn-outline-goodYellow">{{ __('Add map') }}<i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    </div>
                @endif
            </article>

            <article class="dashboard-contact-card">
                <p class="dashboard-eyebrow">{{ __('The essentials') }}</p>
                <h2>{{ __('Contact details') }}</h2>
                @if($establishment->address != null)
                    <div class="dashboard-contact-item">
                        <span class="dashboard-contact-icon"><i class="fas fa-location-dot" aria-hidden="true"></i></span>
                        <div><span>{{ __('Address:') }}</span><p>{{$establishment->address}}</p></div>
                    </div>
                @endif
                @if($establishment->phone != null)
                    <div class="dashboard-contact-item">
                        <span class="dashboard-contact-icon"><i class="fas fa-phone" aria-hidden="true"></i></span>
                        <div><span>{{ __('Phone:') }}</span><a href="tel:{{$establishment->phone}}">{{$establishment->phone}}</a></div>
                    </div>
                @endif
            </article>
        </section>
    </div>
@endsection
