@extends('layouts.app')
@section('imports')
<style>
    .button{
       

    }
</style>
@endsection
@section('content')
<!-- Modal crear carta -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Carta nueva</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{route('crearCarta')}}">
        <div class="modal-body container">
            <div class="row">
                <label for="" placeholder="Nombre de la carta" class="col-10">Nombre de la carta:</label>
            </div>
            <div class="row">
                <input class="col-10 ml-3" type="text">
            </div>
            <div class="row mt-2">
                <label class="col-xl-12" for="">Icono</label>
            </div>
            <div class="row">
                <select name="" class="col-xl-6 ml-3" id="">
                    <option value="">Comida</option>
                    <option value="">Vino</option>
                    <option value="">Postre</option>
                  </select>
            </div>
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-brown" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-brown">Crear carta</button>
        </div>
    </form>
      </div>
    </div>
  </div>
<div class="container">
    <div class="row">
        <h3 class="col-12">Cartas</h3>
    </div>
    <div class="row">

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