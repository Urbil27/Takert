@extends('layouts.app')
@section('mainClass', 'workspace-main')
@section('imports')

@endsection
@section('content')

<div class="container">
    <div class="row">
        <h3 class="col-12">{{ __('Establishments') }}</h3>
    </div>
    <div class="row">
        @foreach($establishments as $establishment)
        <a href="/establishments/{{$establishment->id}}"class="col-md-4 bg-white rounded shadow-sm text-center clicable" style="text-decoration: none!important;">
       
           
            <div class="text-brown" style="font-size:100px;">
                <img src="/img/establishment.png" alt=""style="height: 100px;">
            </div> 
            <div class="text-dark" style="font-size: 30px; padding-bottom:40px;">
                {{$establishment->name}}
            </div>
        
    </a>
        @endforeach
    </div>
</div>
@endsection