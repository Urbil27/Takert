@extends('layouts.app')
@section('mainClass', 'workspace-main')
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
<iframe class="document-frame" title="Carta {{ $carta->nombre }}" src="{{asset('storage/'.$carta->URLPDF)}}"></iframe>



@endsection
