@extends('layouts.app')
@section('imports')

@endsection
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')
<div class="container">
    <div class="row">
        <h1>Banear usuario {{$user->name}}</h1>
    </div>

    <div class="row">
        <div class="container">
            <form action="/admin/ban-user" method="post">
              @csrf
                <div>
                    <button class="btn btn-danger mt-3">Banear</button>
                </div>
        </div>
       
            
            <input type="hidden" value="{{$user->id}}" name="id">
        </form>
    </div>

</div>
@endsection