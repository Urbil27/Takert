@extends('layouts.app')
@section('imports')

@endsection
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')

<div class="container">
    <div class="row">
        <h3 class="col-12">Establecimientos</h3>
    </div>
    <div class="row">
        @foreach($establecimientos as $establecimiento)
        <a href="/establecimientos/{{$establecimiento->id}}"class="col-xl-4 bg-white rounded shadow-sm text-center clicable" style="text-decoration: none!important;">
       
           
            <div class="text-brown" style="font-size:100px;">
                <img src="/img/establecimiento.png" alt=""style="height: 100px;">
            </div> 
            <div class="text-dark" style="font-size: 30px; padding-bottom:40px;">
                {{$establecimiento->nombre}}
            </div>
        
    </a>
        @endforeach
    </div>
</div>
@endsection