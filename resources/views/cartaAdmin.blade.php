@extends('layouts.app')
@section('imports')
<link rel="stylesheet" href="/dropzone/dist/dropzone.css">
<script src="dropzone/dist/dropzone.js"></script>


@endsection
@section('content')
<!-- Modal Editar carta-->
<div class="modal fade" id="ModalEditarCarta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Editar carta</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="/editarCarta" method="post">
        @csrf
        <input type="hidden" name="id" value="{{$carta->id}}">
        <div class="modal-body">
          <label for="nombre">Modificar el nombre de la carta</label>
          <input type="text" class="form-control" name="nombre" value="{{$carta->nombre}}">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-goodYellow">Guardar</button>
          <a href="/borrarCarta/{{$carta->id}}"><button type="button" class="btn btn-danger">Eliminar carta</button></a>
          
        </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Crear Sección -->
<div class="modal fade" id="ModalCrearSeccion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Crear sección</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="/crearSeccion" method="post">
          @csrf
          <input type="hidden" name="id" value="{{$carta->id}}">
          <input type="hidden" name="establecimientoId" value="{{$carta->establecimientoId}}">
       
        <div class="modal-body">
          <label for="">Nombre</label>
          <input name="nombre" type="text" class="form-control" placeholder="Nombre de la sección">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-goodYellow">Crear</button>
        </div>
      </form>
      </div>
    </div>
  </div>
  <!-- Modal crear producto GENERAR UN MODAL DE ESTOS POR SECCION CON DATA TARGET DISTINTOS -->
  @foreach($secciones as $seccion)
    <!-- Modal Editar seccion -->
<div class="modal fade" id="ModalEditarSeccion{{$seccion['id']}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Editar seccion</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="/editarSeccion" method="post">
        @csrf
        <input type="hidden" value="{{$seccion['id']}}" name="id">
        <div class="modal-body">
          <label for="nombre">Modificar el nombre de la sección</label>
          <input type="text" class="form-control" name="nombre" value="{{$seccion['nombre']}}">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
          <button type="seccion" class="btn btn-goodYellow">Guardar</button>
          <a href="/borrarSeccion/{{$seccion['id']}}"><button type="button" class="btn btn-danger">Eliminar sección</button></a>
          
        </div>
        </form>
      </div>
    </div>
  </div>
  <!--Modal crear producto-->
<div class="modal fade" id="ModalCrearProducto{{$seccion['id']}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Crear producto</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="/crearProducto" method="post" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="seccionId" value="{{$seccion['id']}}">
          <input type="hidden" name="id" value="{{$carta->id}}">
          <input type="hidden" name="establecimientoId" value="{{$carta->establecimientoId}}">
          <div class="modal-body">
          <label for="imagen">Imagen</label>
          <br>
          <input type="file" name="imagen">  
            <br>
            <label for="nombre">Nombre</label>
            <input type="text" class="form-control" name="titulo" placeholder="Nombre del producto">
            <label for="">Descripcion</label>
            <textarea name="descripcion" class="form-control" id="" cols="30" rows="10" placeholder="Descripción"></textarea>
            <label for="">Precio</label>
            <input type="number" class="form-control" name="precio" placeholder="Precio">
            <!--checkboxes de alergenos aqui-->
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-goodYellow">Guardar</button>
            
          </div>
          </form>
      </div>
    </div>
  </div>
  @foreach($seccion['productos'] as $producto)
<!-- Modal Editar producto -->
<div class="modal fade" id="ModalEditarProducto{{$producto->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Editar producto</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="/editarProducto" method="post" enctype="multipart/form-data">
        @csrf
          <input type="hidden" name="id" value="{{$producto->id}}">
        <div class="modal-body">
        <label for="imagen">Imagen</label>
        <br>
        <input type="file" id="file" name="imagen"/>

          <label for="nombre">Modificar el nombre del producto</label>
          <input type="text" class="form-control" name="nombre" value="{{$producto->titulo}}">
          <label for="">Descripcion</label>
          <textarea name="descripcion" class="form-control" id="" cols="30" rows="10">{{$producto->descripcion}}</textarea>
          <label for="">Precio</label>
          <input name="precio" type="number" class="form-control" value="{{$producto->precio}}">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-goodYellow">Guardar</button>
          <a href="/borrarProducto/{{$producto->id}}"><button type="button" class="btn btn-danger">Eliminar producto</button></a>
        </div>
        </form>
      </div>
    </div>
  </div>
  @endforeach
  @endforeach
<div class="container">
    <div class="row">
<h3 style="padding-top: 6px;">{{$carta->nombre}}</h3>
<button class="btn" data-toggle="modal" data-target="#ModalEditarCarta"><i class="fas fa-cog"></i></button>
    </div>
</div>
@foreach($secciones as $seccion)
<div class="container border">
    <div class="row border">
        <h4 class="" style="padding-top:6px;">{{$seccion['nombre']}}</h4>
        <button class="btn" data-toggle="modal" data-target="#ModalEditarSeccion{{$seccion['id']}}"><i class="fas fa-cog"></i></button>
    </div>
    @foreach($seccion['productos'] as $producto)
    <div class="row">
        <div class="container col-12 col-xl-6 col-md-6 col-xs-9 col-sm-7">
            <div class="row bg-lightGray">
               <button class="btn text-white" data-toggle="modal" data-target="#ModalEditarProducto{{$producto->id}}"><i class="fas fa-cog"></i></button>
            </div>
            <div class="row">
                <img class="col-12" style="padding-top:6px;" src="{{asset('storage/'.$producto->imagen)}}"  alt="Foto bocata">
            </div>
            <div class="row">
                <h4 class="col-8"style="padding-top:6px; font-size:30px;">{{$producto->titulo}}</h4>
               
            </div>
            @if($producto->altramuz==true || $producto->apio==true || $producto->cacahuetes==true || $producto->cereales==true || $producto->crustaceo==true || $producto->frutosSecos==true || $producto->huevos==true || $producto->lacteos==true || $producto->moluscos==true || $producto->mostaza==true || $producto->sesamo==true || $producto->soja==true || $producto->sulfitos==true || $producto->pescado==true)
            <div class="row">
              <p class="col-12">Información de alérgenos:</p>
            </div>
            <div class="row">
              <div class="col-12">
                @if($producto->altramuz==true)
                  <img src="/img/alergenos/simbolo-alergeno-altramuz.png"  style="height: 45px;" alt="Altramuz">
                @endif
                @if($producto->apio==true)
                  <img src="/img/alergenos/simbolo-alergeno-apio.png" style="height: 45px;" alt="Apio">
                @endif
                @if($producto->cacahuetes==true)
                  <img src="/img/alergenos/simbolo-alergeno-cacahuetes.png"  style="height: 45px;" altalt="Cacahuetes">
                @endif
                @if($producto->cereales==true)
                  <img src="/img/alergenos/simbolo-alergeno-cereales.png"  style="height: 45px;" altalt="Cereales">
                @endif
                @if($producto->crustaceo==true)
                  <img src="/img/alergenos/simbolo-alergeno-crustaceo.png"  style="height: 45px;" altalt="Crustaceo">
                @endif
                @if($producto->frutosSecos==true)
                  <img src="/img/alergenos/simbolo-alergeno-frutos-secos.png"  style="height: 45px;" altalt="Frutos secos">
                @endif
                @if($producto->huevos==true)
                  <img src="/img/alergenos/simbolo-alergeno-huevos.png"  style="height: 45px;" altalt="Huevos">
                @endif
                @if($producto->lacteos==true)
                  <img src="/img/alergenos/simbolo-alergeno-lacteos.png"  style="height: 45px;" altalt="Lacteos">
                @endif
                @if($producto->moluscos==true)
                  <img src="/img/alergenos/simbolo-alergeno-moluscos.png"  style="height: 45px;" altalt="Moluscos">
                @endif
                @if($producto->mostaza==true)
                  <img src="/img/alergenos/simbolo-alergeno-mostaza.png"  style="height: 45px;" altalt="Mostaza">
                @endif
                @if($producto->sesamo==true)
                  <img src="/img/alergenos/simbolo-alergeno-sesamopng.png"  style="height: 45px;" altalt="Sesamo">
                @endif
                @if($producto->soja==true)
                  <img src="/img/alergenos/simbolo-alergeno-soja.png"  style="height: 45px;" altalt="Soja">
                @endif
                @if($producto->sulfitos==true)
                  <img src="/img/alergenos/simbolo-alergeno-sulfitos.png"  style="height: 45px;" altalt="Sulfitos">
                @endif
                @if($producto->pescado==true)
                <img src="/img/alergenos/simbolo-pescado-alergenos.png"  style="height: 45px;" altalt="Pescado">
                @endif
            </div>
              </div>
                
            @endif
            <div class="row">
                <p class="col-12">
                    {{$producto->descripcion}}

                </p>
            </div>
            <div class="row">
                <h4 class="col-12 text-right" style=" font-size:30px;">{{$producto->precio}}€</h4>
            </div>
        </div>
        
    </div>
    @endforeach
    <div class="row">
        <div class="container col-12 col-xl-6 col-md-6 col-xs-9 col-sm-7 pt-xl-3 pb-xl-3 pt-2 pb-2">
            <button class="col-12 bg-white rounded shadow-sm text-center clicable" style=" border-width: 0px!important;" data-toggle="modal" data-target="#ModalCrearProducto{{$seccion['id']}}">
           
                <div class="text-brown" style="font-size:100px;">
                    +
                </div> 
                <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
                    Nuevo producto
                </div>
            </button>
        </div>
    </div>
</div>
@endforeach
<div class="container  pt-xl-5 pb-xl-5  pt-sm-2 pb-sm-2">
    <button class="col-12 bg-white rounded shadow-sm text-center clicable" style=" border-width: 0px!important;" data-toggle="modal" data-target="#ModalCrearSeccion">
           
        <div class="text-brown" style="font-size:100px;">
            +
        </div> 
        <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
            Nueva sección
        </div>
    </button>
</div>
@endsection