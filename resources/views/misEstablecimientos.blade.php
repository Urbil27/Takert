@extends('layouts.app')
@section('imports')
    <script src="https://cdn.jsdelivr.net/npm/pselect.js@4.0.1/dist/pselect.min.js">
    </script>
    <script>
        var errorText = '';
        var validName, validNumber, validPhone, validCif, validAddress, validCityAndProvince;
        var validForm = false;

        function validateSelect (selectItem) {
            return parseInt(selectItem.value) !== -1;
        }

        function isValidCif() {
            let cif = document.getElementById("cif").value;
            if (!cif || cif.length !== 9) {
                return false;
            }

            var letters = ['J', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'];
            var digits = cif.substr(1, cif.length - 2);
            var letter = cif.substr(0, 1);
            var control = cif.substr(cif.length - 1);
            var sum = 0;
            var i;
            var digit;

            if (!letter.match(/[A-Z]/)) {
                return false;
            }

            for (i = 0; i < digits.length; ++i) {
                digit = parseInt(digits[i]);

                if (isNaN(digit)) {
                    return false;
                }

                if (i % 2 === 0) {
                    digit *= 2;
                    if (digit > 9) {
                        digit = parseInt(digit / 10) + (digit % 10);
                    }

                    sum += digit;
                } else {
                    sum += digit;
                }
            }

            sum %= 10;
            if (sum !== 0) {
                digit = 10 - sum;
            } else {
                digit = sum;
            }

            if (letter.match(/[ABEH]/)) {
                return String(digit) === control;
            }
            if (letter.match(/[NPQRSW]/)) {
                return letters[digit] === control;
            }
            validCif = String(digit) === control || letters[digit] === control;
            if(!validCif) {
                errorText += 'Introduce un cif válido \n';
            }
            return validCif;
        }

        function checkCif() {
            var cifs = document.getElementById('cif').value.split(',');

            for (var i = 0; i < cifs.length; ++i) {
                if (isValidCif(cifs[i].trim())) {
                    return true;
                } else {
                    errorText += 'Introduce un código cif válido \n';
                    return false;
                }
            }
        }

        function validatePhone() {
            let phoneNumber = document.getElementById('telefono').value.split(',');
            let phoneRegex = RegExp(/\d{9}/g);
            let validPhone = phoneRegex.test(phoneNumber);
            if(!validPhone) {
                errorText += 'por favor, introduce un teléfono válido \n';
            }
            return validPhone;
        }

        function validateName() {
            let name = document.getElementById('nombre').value.split(',');
            let nameRegex = RegExp(/[A-z]{1,40}/g);
            let validName = nameRegex.test(name);
            if(!validName) {
                errorText += 'por favor, introduce un nombre válido \n';
            }
            return validName;
        }

        function validateAddress() {
            let address = document.getElementById('direccion').value.split(',');
            let addressRegex = RegExp(/[A-z]{1,150}/g);
            let validAddress = addressRegex.test(address);
            if(!validAddress) {
                errorText += 'por favor, introduce una dirección válida \n';
            }
            return validAddress;
        }

        function validateCityAndProvince() {
            let city = document.getElementById('ps-mun');
            let province = document.getElementById('ps-prov');
            let validCity = validateSelect(city);
            let validProvince = validateSelect(province);
            if(validCity === false || validProvince === false){
                errorText += 'Por favor, escoge una provincia y una ciudad \n';
            }
            return validCity && validProvince;
        }

        function validar() {
            if(errorText !== ''){
                errorText = '';
            }

            validName = validateName();
            validPhone = validatePhone();
            validCif = checkCif();
            validAddress = validateAddress();
            validCityAndProvince = validateCityAndProvince();

            validForm =
                validName &&
                validPhone &&
                validCif &&
                validAddress &&
                validCityAndProvince;

            console.log(validForm, "validForm");
            if (!validForm) {
                alert(errorText);
                return;
            }
            let formulario = document.getElementById("formulario");
            //formulario.submit();
        }
    </script>

@endsection
@section('navAttrb')
    navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')
    @if(count($establecimientos) < 1)
        <!-- Modal crear establecimiento -->
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Establecimiento nuevo</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{route('crearEstablecimiento')}}" id="formulario" method="post">
                        @csrf
                        <div class="modal-body container">
                            <div class="form-group row">
                                <label for="nombre" class="col-md-4 col-form-label text-md-right">Nombre del
                                    establecimiento</label>
                                <div class="col-md-6">
                                    <input id="nombre" type="text" name="name" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="telefono" class="col-md-4 col-form-label text-md-right">Teléfono</label>
                                <div class="col-md-6">
                                    <input id="telefono" type="text" name="telefono" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="cif" class="col-md-4 col-form-label text-md-right">CIF</label>
                                <div class="col-md-6">
                                    <input id="cif" type="text" name="cif" class="form-control">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="nombre" class="col-md-4 col-form-label text-md-right">Calle y número</label>
                                <div class="col-md-6">
                                    <input id="direccion" type="text" name="direccion" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="nombre" class="col-md-4 col-form-label text-md-right">Provincia</label>
                                <div class="col-md-6">
                                    <select name="provincia" id="ps-prov" class="form-control"></select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="nombre" class="col-md-4 col-form-label text-md-right">Municipio</label>
                                <div class="col-md-6">
                                    <select name="municipio" id="ps-mun" class="form-control"></select>
                                </div>
                            </div>
                            <script>
                                // Crear el selector pasandole los elementos del dom.
                                var prov = document.getElementById('ps-prov');
                                var mun = document.getElementById('ps-mun');
                                new Pselect().create(prov, mun);
                            </script>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar
                            </button>
                            <button type="button" onclick="validar()" class="btn btn-goodYellow">Crear carta</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
    <div class="container">
        <div class="row">
            <h3 class="col-12">Establecimientos</h3>
        </div>
        <div class="row">
            @foreach($establecimientos as $establecimiento)
                <a href="/misEstablecimientos/{{$establecimiento->id}}"
                   class="col-xl-4 bg-white rounded shadow-sm text-center clicable"
                   style="text-decoration: none!important;">


                    <div class="text-brown" style="font-size:100px;">
                        <img src="/img/establecimiento.png" alt="" style="height: 100px;">
                    </div>
                    <div class="text-dark" style="font-size: 30px; padding-bottom:40px;">
                        {{$establecimiento->nombre}}
                    </div>

                </a>
            @endforeach
            @if(count($establecimientos) < 1)
                <button class="col-xl-4 bg-white rounded shadow-sm text-center clicable"
                        style=" border-width: 0px!important;" data-toggle="modal" data-target="#exampleModal">

                    <div class="text-brown" style="font-size:100px;">
                        +
                    </div>
                    <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
                        Nuevo establecimiento
                    </div>
                </button>
            @endif
            <div>

            </div>
        </div>
    </div>
@endsection
