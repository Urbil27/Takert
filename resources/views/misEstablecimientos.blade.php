@extends('layouts.app')
@section('imports')
<script src="https://cdn.jsdelivr.net/npm/pselect.js@4.0.1/dist/pselect.min.js" ></script>

<style>
    .button{
       

    }
</style>
@endsection
@section('content')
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
        <form action="{{route('crearEstablecimiento')}}" method="post">
            @csrf
        <div class="modal-body container">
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
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-goodYellow">Crear carta</button>
        </div>
    </form>
      </div>
    </div>
  </div>
<div class="container">
    <div class="row">
        <h3 class="col-12">Establecimientos</h3>
    </div>
    <div class="row">
        @foreach($establecimientos as $establecimiento)
        <a href="/misEstablecimientos/{{$establecimiento->id}}"class="col-xl-4 bg-white rounded shadow-sm text-center clicable">
       
           
            <div class="text-brown" style="font-size:100px;">
                <img src="/img/establecimiento.png" alt=""style="height: 100px;">
            </div> 
            <div class="text-dark" style="font-size: 30px; padding-bottom:40px;">
                {{$establecimiento->nombre}}
            </div>
        
    </a>
        @endforeach
        <button class="col-xl-4 bg-white rounded shadow-sm text-center clicable" style=" border-width: 0px!important;" data-toggle="modal" data-target="#exampleModal">
           
            <div class="text-brown" style="font-size:100px;">
                +
            </div> 
            <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
                Nuevo establecimiento
            </div>
        </button>
        <div>

        </div>
    </div>
</div>
@endsection