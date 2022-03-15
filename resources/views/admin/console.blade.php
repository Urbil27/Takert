@extends('layouts.app')
@section('imports')

@endsection
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')

@foreach($plans as $plan)
<div class="modal fade" id="delete{{$plan->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Eliminar plan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="/admin/delete-plan" method="post">
          @csrf
        <input type="hidden" name="id" value="{{$plan->id}}">
      
      <div class="modal-body">
        ¿Seguro que quieres eliminar el plan "{{$plan->title}}"? <br>
        Escribe "{{$plan->title}}" para confirmar.
        <input type="text" name="title" class="form-control">
      </div>
      <div class="modal-footer">
        <button type="button" onclick="return false;" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        
        <button type="submit" class="btn btn-danger">Eliminar</button>
       
      </div>
      </form>
    </div>
  </div>
</div>
<div class="modal fade" id="edit{{$plan->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar plan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="/admin/edit-plan" method="post">
          @csrf
        <input type="hidden" name="id" value="{{$plan->id}}">
    
        <div class="modal-body">
            <label for="title">Titulo</label>           
            <input type="text" name="title" class="form-control" value="{{$plan->title}}">
            <label for="identifier">Identificador</label> 
            <input type="text" name="identifier" class="form-control" value="{{$plan->identifier}}">
            <label for="priceId">ID Precio (Stripe)</label> 
            <input type="text" name="stripe_id" class="form-control" value="{{$plan->stripe_id}}">
        </div>

      <div class="modal-footer">
        <button type="button" onclick="return false;" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        
        <button type="submit" class="btn btn-goodYellow">Guardar</button>
       
      </div>
      </form>
    </div>
  </div>
</div>
@endforeach
<div class="container-fluid">
<div class="row">
  <div class="col-3">
    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
      <a class="nav-link active " id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true">Planes de suscripción @if(!count($plans)>0)<i class="fa-solid fa-triangle-exclamation mr-4 text-danger"></i>@endif</a>

      <a class="nav-link " id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false">Usuarios</a>
      <a class="nav-link " id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-messages" role="tab" aria-controls="v-pills-messages" aria-selected="false">Establecimientos</a>
      <a class="nav-link " id="v-pills-cartas-tab" data-toggle="pill" href="#v-pills-cartas" role="tab" aria-controls="v-pills-cartas" aria-selected="false">Cartas</a>
      <a class="nav-link " id="v-pills-settings-tab" data-toggle="pill" href="#v-pills-settings" role="tab" aria-controls="v-pills-settings" aria-selected="false">Ajustes generales</a>

    </div>
  </div>
  <div class="col-9">
    <div class="tab-content" id="v-pills-tabContent">
      <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
        <div class="container">
            <h2>Planes actuales</h2>
            @if(!count($plans)>0)
            <div class="alert alert-danger" role="alert">
                Aún no hay ningún plan dado de alta.
            </div>
            @endif
                <table class="table">
                    <thead class="thead-dark">
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Titulo</th>
                        <th scope="col">Identificador</th>
                        <th scope="col">ID Precio (Stripe)</th>
                        <th scope="col">Controles</th>
                        </tr>
                    </thead>
           
                    <tbody>
                    @foreach($plans as $plan)
                        <tr>
                        <th scope="row">{{$plan->id}}</th>
                        <td>{{$plan->title}}</td>
                        <td>{{$plan->identifier}}</td>
                        <td>{{$plan->stripe_id}}</td>
                        <td>
                            <button data-toggle="modal" data-target="#delete{{$plan->id}}" class="btn"><i class="fa-solid fa-trash-can mr-4 text-danger"></i></button>
                            <button data-toggle="modal" data-target="#edit{{$plan->id}}" class="btn"><i class="fa-solid fa-pen"></i></button>
                            
                        </td>
                        </tr>
                    @endforeach
                        <tr>
                            <form action="/admin/create-plan" method="post">
                                @csrf
                                <th scope="row"> </th>
                                <td><input name="title" type="text" class="form-control" placeholder="Titulo"></td>
                                <td><input name="identifier" type="text" class="form-control" placeholder="Identificador"></td>
                                <td><input name="stripe_id" type="text" class="form-control" placeholder="ID Precio"></td>
                                <td>
                                <button class="btn "> <i class="fa-solid fa-floppy-disk"></i></button>
                                </td>
                            </form>
                        </tr>
                    </tbody>
                </table>
           
            
        </div>
      </div>
      <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
        <table class="table">
          <thead class="thead-dark">
              <tr>
              <th scope="col">#</th>
              <th scope="col">Nombre</th>
              <th scope="col">Correo electrónico</th>
              <th scope="col">Verificado</th>
              <th scope="col">ID Stripe</th>
              <th scope="col">Tipo de MP</th>
              <th scope="col">Fin periodo prueba</th>
              <th scope="col">Controles</th>
              </tr>
          </thead>
        
          <tbody>
          @foreach($users as $user)
              <tr @if($user->banned == true) class="bg-danger " @endif >
              <th scope="row">{{$user->id}}</th>
              <td>{{$user->name}}</td>
              <td>{{$user->email}}</td>
              <td>{{$user->email_verified_at}}</td>
              <td>{{$user->stripe_id}}</td>
              <td>{{$user->pm_type}}</td>
              <td>{{$user->trial_ends_at}}</td>
              <td>
              @if($user->banned == false)
                <form action="/admin/console/ban-user">
                  @csrf
                  <input type="hidden" name="userId" value="{{$user->id}}">
                  <button type="submit" data-target="#delete{{$user->id}}" class="btn"><i class="fa-solid fa-ban text-danger"></i></button>

                </form>
              @else
              <form action="/admin/unban-user" method="post">
                  @csrf
                  <input type="hidden" name="userId" value="{{$user->id}}">
                  <button type="submit" data-target="#delete{{$user->id}}" class="btn"><i class="fa-solid fa-check text-success"></i></button>

                </form>
              @endif
                <form action="/admin/console/edit-user">
                  @csrf
                <input type="hidden" name="userId" value="{{$user->id}}">
                <button type="submit" data-target="#edit{{$user->id}}" class="btn"><i class="fa-solid fa-pen"></i></button>

                </form>
                  
              </td>
              </tr>
          @endforeach
             
          </tbody>
        </table>
      </div>
      <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">

      <table class="table">
  <thead class="thead-dark">
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nombre</th>
      <th scope="col">CIF</th>
      <th scope="col">Teléfono</th>
    </tr>
  </thead>
  <tbody>
    @foreach($establishments as $establishment)
    <tr>
      <th scope="row">{{$establishment->id}}</th>
      <td>{{$establishment->nombre}}</td>
      <td>{{$establishment->cif}}</td>
      <td>{{$establishment->telefono}}</td>
    </tr>
    @endforeach
   
  </tbody>
</table>


      </div>
      <div class="tab-pane fade" id="v-pills-cartas" role="tabpanel" aria-labelledby="v-pills-cartas-tab">cartas</div>
      <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">...</div>
      
    </div>
  </div>
</div>
</div>

@endsection