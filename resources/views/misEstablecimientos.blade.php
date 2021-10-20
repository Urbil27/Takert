@extends('layouts.app')
@section('imports')
<script src="https://cdn.jsdelivr.net/npm/pselect.js@4.0.1/dist/pselect.min.js" ></script>

<style>
    .button{
       

    }
</style>
<script>
         // document.addEventListener("DOMContentLoaded", function() {
       // document.getElementById("formulario").addEventListener('submit', validar); 
    //});
    /*
function validateCIF(cif)
{
	//Quitamos el primer caracter y el ultimo digito
	var valueCif=cif.substr(1,cif.length-2);
 
	var suma=0;
 
	//Sumamos las cifras pares de la cadena
	for(i=1;i<valueCif.length;i=i+2)
	{
		suma=suma+parseInt(valueCif.substr(i,1));
	}
 
	var suma2=0;
 
	//Sumamos las cifras impares de la cadena
	for(i=0;i<valueCif.length;i=i+2)
	{
		result=parseInt(valueCif.substr(i,1))*2;
		if(String(result).length==1)
		{
			// Un solo caracter
			suma2=suma2+parseInt(result);
		}else{
			// Dos caracteres. Los sumamos...
			suma2=suma2+parseInt(String(result).substr(0,1))+parseInt(String(result).substr(1,1));
		}
	}
 
	// Sumamos las dos sumas que hemos realizado
	suma=suma+suma2;
 
	var unidad=String(suma).substr(1,1)
	unidad=10-parseInt(unidad);
 
	var primerCaracter=cif.substr(0,1).toUpperCase();
 
	if(primerCaracter.match(/^[FJKNPQRSUVW]$/))
	{
		//Empieza por .... Comparamos la ultima letra
		if(String.fromCharCode(64+unidad).toUpperCase()==cif.substr(cif.length-1,1).toUpperCase())
			return true;
	}else if(primerCaracter.match(/^[XYZ]$/)){
		//Se valida como un dni
		var newcif;
		if(primerCaracter=="X")
			newcif=cif.substr(1);
		else if(primerCaracter=="Y")
			newcif="1"+cif.substr(1);
		else if(primerCaracter=="Z")
			newcif="2"+cif.substr(1);
		return validateDNI(newcif);
	}else if(primerCaracter.match(/^[ABCDEFGHLM]$/)){
		//Se revisa que el ultimo valor coincida con el calculo
		if(unidad==10)
			unidad=0;
		if(cif.substr(cif.length-1,1)==String(unidad))
			return true;
	}else{
		//Se valida como un dni
		return false;
       
	}

	return false;
  
}
*/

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
			return true;
  	} else {
  		return false;
  	}
  }
}


function validar(){
    var cif = document.getElementById("cif").value;
    console.log("el cif es "+ cif);
    if(checkCif(cif)){
        var formulario = document.getElementById("formulario");
       formulario.submit();
    }
    else{
        alert("El CIF introducido no es correcto");
        return;
    }
}
</script>

@endsection
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')
@if(count($establecimientos) < 1)
<!-- Modal crear establecimiento -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                <label for="nombre" class="col-md-4 col-form-label text-md-right">Nombre del establecimiento</label>

                <div class="col-md-6">
                    <input id="nombre" type="text"  name="name" class="form-control">

                        
  
                </div>
            </div>
            <div class="form-group row">
                <label for="telefono" class="col-md-4 col-form-label text-md-right">Teléfono</label>

                <div class="col-md-6">
                    <input id="telefono" type="text"  name="telefono" class="form-control">

                        
  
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
          <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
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
        <a href="/misEstablecimientos/{{$establecimiento->id}}"class="col-xl-4 bg-white rounded shadow-sm text-center clicable" style="text-decoration: none!important;">
       
           
            <div class="text-brown" style="font-size:100px;">
                <img src="/img/establecimiento.png" alt=""style="height: 100px;">
            </div> 
            <div class="text-dark" style="font-size: 30px; padding-bottom:40px;">
                {{$establecimiento->nombre}}
            </div>
        
    </a>
        @endforeach
        @if(count($establecimientos) < 1)
        <button class="col-xl-4 bg-white rounded shadow-sm text-center clicable" style=" border-width: 0px!important;" data-toggle="modal" data-target="#exampleModal">
           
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