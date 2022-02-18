@extends('layouts.app')
@section('navAttrb')
    navbar-light bg-white mb-0 shadow-sm
@endsection
@section('imports')
    <script>

        function mostrarInputPDF() {
            var principal = document.getElementById('cartaPDF')
            var checkbox2 = document.getElementById('customSwitches');
            var div = document.createElement('div');
            div.setAttribute('class', 'custom-file ml-3 mr-3 mt-3');
            var input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('class', 'custom-file-input');
            input.setAttribute('name', 'PDFFile');
            var label = document.createElement('label');
            label.setAttribute('class', 'custom-file-label');
            var textoLabel = document.createTextNode('Seleccionar PDF');
            label.appendChild(textoLabel);
            div.appendChild(input);
            div.appendChild(label);


            if (checkbox2.checked) {
                principal.appendChild(div);
            } else {
                while (principal.firstChild) {
                    principal.removeChild(principal.lastChild);
                }
            }
        }


    </script>
    <script language="Javascript">
        function imprSelec(nombre) {
            var ficha = document.getElementById(nombre);
            var ventimp = window.open(' ', 'popimpr');
            ventimp.document.write(ficha.innerHTML);
            ventimp.document.close();
            ventimp.print();
            ventimp.close();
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
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
          integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
          crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
            integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
            crossorigin=""></script>
    <style>
        #mapid {
            height: 180px;
        }

        #createmap {
            height: 500px;
        }
    </style>
    @if($establecimiento->latitud != null && $establecimiento->longitud != null)
        <script>
            var latitud = {{$establecimiento->latitud}};
            var longitud = {{$establecimiento->longitud}};
            var map;
            var marker = new L.Marker([latitud, longitud]);
            window.onload = function () {
                map = L.map('mapid').setView([latitud, longitud], 17);
                L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                    maxZoom: 20,
                    subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                }).addTo(map);
                marker.addTo(map);
            }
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
                labelCampoPrecio.appendChild(document.createTextNode("Precio del menú"))
                var campoPrecio = document.createElement('input');
                labelCampoPrecio.setAttribute("class", "ml-3");
                campoPrecio.setAttribute("type", "number");
                campoPrecio.setAttribute("step", "0.01");
                campoPrecio.setAttribute("name", "precio");
                campoPrecio.setAttribute("class", "col-10 ml-3 form-control");
                var precioMenu = document.getElementById("precioMenu");

                if (checkbox.checked) {
                    precioMenu.appendChild(labelCampoPrecio);
                    precioMenu.appendChild(campoPrecio);

                } else {
                    while (precioMenu.firstChild) {
                        precioMenu.removeChild(precioMenu.lastChild);
                    }
                }
            }

            function validateCartaName() {
                let name = document.getElementById("nombreCarta").value.split(',');
                let nameRegex = RegExp(/[A-z]{1,40}/g);
                let validName = nameRegex.test(name);
                return validName;
            }

            function validarFormularioCarta() {
                let errorMsg = '';
                let form = document.getElementById("formCreateCarta");
                let priceCheckBox = document.getElementById('customSwitch1');
                let pdfCheckBox = document.getElementById('customSwitches');
                if(pdfCheckBox.checked) {
                    let dataInput = document.getElementsByName('PDFFile');
                    if(
                        dataInput !== undefined &&
                        dataInput !== null &&
                        dataInput[0] !== undefined &&
                        dataInput[0].value === ''
                    ) {
                        errorMsg += 'Por favor, añade una carta en formato pdf \n';
                    }
                }
                if(priceCheckBox.checked) {
                    let campoPrecio = document.createElement('input');
                    if(campoPrecio.value === ''){
                        errorMsg += 'Por favor, introduce un precio válido \n';
                    }
                }
                if(!validateCartaName()){
                    errorMsg += 'por favor, introduce un nombre de carta válido';
                }
                if(errorMsg === ''){
                    form.submit();
                    return;
                }
                alert(errorMsg);
            }
        </script>
        <script>
            function redireccionar() {

                location.href = '/misEstablecimientos/{{$establecimiento->id}}/add-map';

            }
        </script>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Carta nueva</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{route('crearCarta')}}" method="post" id="formCreateCarta" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="{{$establecimiento->id}}" name="establecimientoId">

                    <div class="modal-body container">
                        <div class="row">
                            <label for="" placeholder="Nombre de la carta" class="col-10">Nombre de la carta:</label>
                        </div>
                        <div class="row">
                            <input class="col-10 ml-3 form-control" id="nombreCarta" name="nombre" type="text">
                        </div>
                        <div class="row mt-2">
                            <label class="col-xl-12" for="">Icono</label>
                        </div>
                        <div class="row">
                            <select name="icono" class="col-xl-6 col-sm-10 ml-3 form-control" id="iconoSelect">
                                <option value="1">Comida</option>
                                <option value="2">Vino</option>
                                <option value="3">Postre</option>
                            </select>
                            <img src="/img/iconos_cartas/1.png" class="col-4" id="icono" alt="prueba">
                        </div>

                        <div class="row">
                            <!-- Default switch -->
                            <div class="custom-control custom-switch  ml-3 mt-2">
                                <input type="checkbox" onchange="mostrarInputPDF()" onload="mostrarInputPDF()"  class="custom-control-input"
                                       name="PDF" id="customSwitches">
                                <label class="custom-control-label" for="customSwitches">Carta PDF</label>
                            </div>
                        </div>
                        <div class="row" id="cartaPDF">

                        </div>
                        <div class="row">

                            <div class="custom-control custom-switch ml-3 mt-2">
                                <input type="checkbox" onchange="mostrarPrecio()" name="menu"
                                       class="custom-control-input" id="customSwitch1">
                                <label class="custom-control-label" for="customSwitch1">Carta tipo menú.</label>
                            </div>

                        </div>
                        <div class="row" id="precioMenu">
                        </div>
                        <script>
                            var icono = document.getElementById("icono");
                            var iconoSelect = document.getElementById("iconoSelect");
                            mostrarInputPDF();
                            mostrarPrecio();
                            function loadCartaIcon() {
                                icono.setAttribute("src", "/img/iconos_cartas/" + iconoSelect.selectedOptions[0].value + ".png");
                            }

                            if(parseInt(iconoSelect.value) !== -1){
                                loadCartaIcon();
                            }
                            iconoSelect.addEventListener("change", () => {
                                loadCartaIcon();
                            });
                        </script>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
                        <button type="button" onclick="validarFormularioCarta()" class="btn btn-goodYellow">Crear
                            carta
                        </button>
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
                    <h5 class="modal-title" id="QRModalLabel">QR de tu establecimiento</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body ">
                    <p>Desde este codigo QR tus clientes podrán acceder a tus cartas e información sobre tu
                        establecimiento:</p>
                    <div class="text-center">
                        <div class="" style="padding: 50px;">
                            <div id="CodigoQR">
                                {!!QrCode::size(300)->generate('https://takert.com/establecimientos/'.$establecimiento->id)!!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
                    <a href="javascript:imprSelec('CodigoQR')">
                        <button class="btn btn-goodYellow">Imprimir</button>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <h3 class="col-10">{{$establecimiento->nombre}}</h3>
            <button class=" col-2 btn btn-outline-brown" data-toggle="modal" data-target="#QRModal">Obtener QR</button>
        </div>
        <div class="row">
            @if($establecimiento->latitud != null && $establecimiento->longitud != null)
                <div
                    class="@if($establecimiento->telefono != null || $establecimiento->direccion != null) col-6 @else col-12 @endif"
                    id="mapid">

                </div>
            @else
                <button class="col-xl-4 bg-white rounded shadow-sm text-center clicable"
                        style=" border-width: 0px!important;" onclick="redireccionar()">

                    <div class="text-brown" style="font-size:100px;">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
                        Añadir mapa
                    </div>
                </button>
            @endif
            <div class="col-6">
                @if($establecimiento->telefono != null)
                    <p>Telefono: <a href="tel:{{$establecimiento->telefono}}">{{$establecimiento->telefono}}</a></p>
                @endif
                @if($establecimiento->direccion != null)
                    <p>Dirección:</p>
                    <p>{{$establecimiento->direccion}}</p>
                @endif
            </div>
        </div>
        <div class="row mt-3">
            <h3 class="col-12">Cartas</h3>
        </div>
        <div class="row">
            @foreach($cartas as $carta)
                <a href="/misEstablecimientos/{{$establecimiento->id}}/{{$carta->id}}"
                   class="col-xl-4 bg-white rounded shadow-sm text-center clicable"
                   style="text-decoration:none!important;">


                    <div class="text-brown" style="font-size:100px;">
                        <img src="/img/iconos_cartas/{{$carta->icono}}.png" alt="" style="height: 100px;">
                    </div>
                    <div class="text-dark" style="font-size: 30px; padding-bottom:40px;">
                        {{$carta->nombre}}
                    </div>

                </a>
            @endforeach
            <button class="col-xl-4 bg-white rounded shadow-sm text-center clicable"
                    style=" border-width: 0px!important;" data-toggle="modal" data-target="#exampleModal">

                <div class="text-brown" style="font-size:100px;">
                    +
                </div>
                <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
                    Carta nueva
                </div>
            </button>
            <div>

            </div>
        </div>
    </div>
@endsection
