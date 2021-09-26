@extends('layouts.app')
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('imports')
<script language="Javascript">
	function imprSelec(nombre) {
	  var ficha = document.getElementById(nombre);
	  var ventimp = window.open(' ', 'popimpr');
	  ventimp.document.write( ficha.innerHTML );
	  ventimp.document.close();
	  ventimp.print( );
	  ventimp.close();
	}
	</script>

<style>
    #iconoSelect{
       margin-top: 50px;

    }
    @media (max-width: 1191px) {
      #iconoSelect{
       margin-top: 0px;

    }
}
</style>
@endsection
@section('content')
<!-- Modal crear carta -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

<script>
function mostrarPrecio(){
  var checkbox = document.getElementById('customSwitch1');
  var labelCampoPrecio = document.createElement('label');
  labelCampoPrecio.appendChild(document.createTextNode("Precio del menú"))
  var campoPrecio = document.createElement('input');
  labelCampoPrecio.setAttribute("class","ml-3");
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
  </script>
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Carta nueva</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{route('crearCarta')}}" method="post">
          @csrf
          <input type="hidden" value="{{$establecimiento->id}}" name="establecimientoId">

        <div class="modal-body container">
            <div class="row">
                <label for="" placeholder="Nombre de la carta" class="col-10">Nombre de la carta:</label>
            </div>
            <div class="row">
                <input class="col-10 ml-3 form-control"  name="nombre" type="text">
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
            <script>
              var icono = document.getElementById("icono");
              var iconoSelect = document.getElementById("iconoSelect");
              iconoSelect.addEventListener("change",()=>{
                icono.setAttribute("src","/img/iconos_cartas/" + iconoSelect.selectedOptions[0].value + ".png");
              });
            </script>
            <div class="row">
              <div class="custom-control custom-switch ml-3 mt-2">
                <input type="checkbox" onchange="mostrarPrecio()" name="menu" class="custom-control-input" id="customSwitch1">
                <label class="custom-control-label" for="customSwitch1">Carta tipo menú.</label>
              </div>
            </div>
            <div class="row" id="precioMenu">
            </div>
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-goodYellow">Crear carta</button>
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
      <div class="modal-body" id="CodigoQR">
        {!!QrCode::size(300)->generate('https://cartarium.com/establecimientos/'.$establecimiento->id)!!}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
        <a href="javascript:imprSelec('CodigoQR')" ><button class="btn btn-goodYellow">Imprimir</button></a>

      </div>
    </div>
  </div>
</div>
<div class="container">
    <div class="row">
        <h3 class="col-10">{{$establecimiento->nombre}} - Cartas</h3>
        <button class=" col-2 btn btn-outline-brown" data-toggle="modal" data-target="#QRModal">Obtener QR</button>
    </div>
    <div class="row">
        @foreach($cartas as $carta)
        <a href="/misEstablecimientos/{{$establecimiento->id}}/{{$carta->id}}"class="col-xl-4 bg-white rounded shadow-sm text-center clicable" style="text-decoration:none!important;">
       
           
          <div class="text-brown" style="font-size:100px;">
              <img src="/img/iconos_cartas/{{$carta->icono}}.png" alt=""style="height: 100px;">
          </div> 
          <div class="text-dark" style="font-size: 30px; padding-bottom:40px;">
              {{$carta->nombre}}
          </div>
      
  </a>
        @endforeach
        <button class="col-xl-4 bg-white rounded shadow-sm text-center clicable" style=" border-width: 0px!important;" data-toggle="modal" data-target="#exampleModal">
           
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