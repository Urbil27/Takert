@extends('layouts.app')
@section('imports')
<script src="https://cdn.jsdelivr.net/npm/pselect.js@4.0.1/dist/pselect.min.js" ></script>
<script>
        document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("formulario").addEventListener('submit', validarFormulario); 
    });
    function isValidCif(cif) {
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

	return String(digit) === control || letters[digit] === control;
}

function checkCif() {
	var cifs = document.getElementById('cif').value.split(',');
  var message = document.getElementsByClassName('message')[0];
  
  for (var i = 0; i < cifs.length; ++i) {
  	if (isValidCif(cifs[i].trim())) {
			message.innerHTML += '<br />CIF ' + cifs[i] + ' válido';
            alert("valido");
            return;
  	} else {
  		message.innerHTML += '<br />CIF ' + cifs[i] + ' no válido';
          alert("no valido");
          return;
  	}
  }
}
function validarFormulario(evento){
checkCif();
}
</script>
@endsection
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Registrar establecimiento</div>

                <div class="card-body">
                    <form method="POST" id="formulario" action="/crearEstablecimiento">
                        @csrf
                        <div class="form-group row">
                            <label for="nombre" class="col-md-4 col-form-label text-md-right">Nombre del establecimiento</label>
                            <div class="col-md-6">
                                <input id="nombre" type="text"  name="name" class="form-control">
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
                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-goodYellow text-white" >
                                    Registrar establecimiento
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection