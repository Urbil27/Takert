@extends('layouts.app')
@section('imports')

@endsection
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')
<div class="container">
    <div class="row">
        <h1>Regalar cuenta a usuario {{$user->name}}</h1>
    </div>

    <div class="row">
        <div class="container">
            <form action="/admin/gift" method="post">
              @csrf
                <div>
                <input type="date" name="trialEnding" class="form-control" value="2018-07-22" min="2018-01-01" max="9999-12-31">
                    <button class="btn btn-danger mt-3">Regalar</button>
                </div>
        </div>
       
            
            <input type="hidden" value="{{$user->id}}" name="id">
        </form>
    </div>

</div>
@endsection