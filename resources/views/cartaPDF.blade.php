@extends('layouts.app')
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')

<iframe src="{{asset('storage/'.$carta->URLPDF)}}" style="height: 70vh; width: 98vw;"></iframe>


@endsection