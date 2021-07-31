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
        <form action="/actualizarProducto" >
        <input type="hidden" name="seccionId" value="{{$seccion['id']}}">
          <input type="hidden" name="id" value="{{$carta->id}}">
          <input type="hidden" name="establecimientoId" value="{{$carta->establecimientoId}}">
        <div class="modal-body">
        <label for="imagen">Imagen</label>
        <br>
        <input type="file" id="file" name="file"/>

          <label for="nombre">Modificar el nombre del producto</label>
          <input type="text" class="form-control" name="nombre" value="Vegetal">
          <label for="">Descripcion</label>
          <textarea name="" class="form-control" id="" cols="30" rows="10"></textarea>
          <label for="">Precio</label>
          <input type="number" class="form-control">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-goodYellow">Guardar</button>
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