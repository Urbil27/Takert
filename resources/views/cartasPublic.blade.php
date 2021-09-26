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
    .button{
       

    }
</style>
@endsection
@section('content')

<div class="container">
    <div class="row">
        <h3 class="col-10">{{$establecimiento->nombre}} - Cartas</h3>
    </div>
    <div class="row">
        @foreach($cartas as $carta)
        <a href="/establecimiento/{{$establecimiento->id}}/{{$carta->id}}"class="col-xl-4 bg-white rounded shadow-sm text-center clicable"style="text-decoration:none!important;">
       
           
          <div class="text-brown" style="font-size:100px;">
              <img src="/img/iconos_cartas/{{$carta->icono}}.png" alt=""style="height: 100px;">
          </div> 
          <div class="text-dark" style="font-size: 30px; padding-bottom:40px;">
              {{$carta->nombre}}
          </div>
      
  </a>
        @endforeach
    </div>
</div>
@endsection