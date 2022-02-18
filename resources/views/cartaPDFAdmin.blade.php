@extends('layouts.app')
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')

    <div class="container">
        <div class="row">
            <a href="/borrarCarta/{{$carta->id}}"><button type="button" class="btn btn-danger">Eliminar carta</button></a>
            @if($carta->activado)
                <a href="/disable-menu/{{$carta->id}}"><button type="button" class="btn btn-danger">Ocultar carta</button></a>
            @else
                <a href="/enable-menu/{{$carta->id}}"><button type="button" class="btn btn-success">Publicar carta</button></a>
            @endif
        </div>
    </div>
<iframe src="{{asset('storage/'.$carta->URLPDF)}}" style="height: 68vh; width: 98vw;"></iframe>



@endsection
