@extends('layouts.app')
@section('content')
<!-- Modal Editar carta-->
<div class="modal fade" id="ModalEditarCarta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          ...
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Editar seccion -->
<div class="modal fade" id="ModalEditarSeccion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          ...
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Editar producto -->
<div class="modal fade" id="ModalEditarProducto" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          ...
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Crear Sección -->
<div class="modal fade" id="ModalCrearSeccion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          ...
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal crear producto GENERAR UN MODAL DE ESTOS POR SECCION CON DATA TARGET DISTINTOS -->
<div class="modal fade" id="ModalCrearProducto" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          ...
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>
<div class="container">
    <div class="row">
<h3 style="padding-top: 6px;">Carta de comidas</h3>
<button class="btn"><i class="fas fa-cog"></i></button>
    </div>
</div>
<div class="container border">
    <div class="row border">
        <h4 class="" style="padding-top:6px;">Bocadillos</h4>
        <button class="btn"><i class="fas fa-cog"></i></button>
    </div>
    <div class="row">
        <div class="container col-12 col-xl-6 col-md-6 col-xs-9 col-sm-7">
            <div class="row bg-lightGray">
               <button class="btn text-white"><i class="fas fa-cog"></i></button>
            </div>
            <div class="row">
                <img class="col-12" style="padding-top:6px;" src="/img/foto-bocata.png"  alt="Foto bocata">
            </div>
            <div class="row">
                <h4 class="col-8"style="padding-top:6px; font-size:30px;">Vegetal</h4>
            </div>
            <div class="row">
                <p class="col-12">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Veritatis rem eaque doloribus laboriosam, similique error unde provident dolore officiis, quaerat praesentium ratione laudantium deserunt at quos ab reprehenderit molestias quo?

                </p>
            </div>
            <div class="row">
                <h4 class="col-12 text-right" style=" font-size:30px;">8,20€</h4>
            </div>
        </div>
        
    </div>
    <div class="row">
        <div class="container col-12 col-xl-6 col-md-6 col-xs-9 col-sm-7 pt-xl-3 pb-xl-3 pt-2 pb-2">
            <button class="col-12 bg-white rounded shadow-sm text-center clicable" style=" border-width: 0px!important;" data-toggle="modal" data-target="#exampleModal">
           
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
<div class="container  pt-xl-5 pb-xl-5  pt-sm-2 pb-sm-2">
    <button class="col-12 bg-white rounded shadow-sm text-center clicable" style=" border-width: 0px!important;" data-toggle="modal" data-target="#exampleModal">
           
        <div class="text-brown" style="font-size:100px;">
            +
        </div> 
        <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
            Nueva sección
        </div>
    </button>
</div>
@endsection