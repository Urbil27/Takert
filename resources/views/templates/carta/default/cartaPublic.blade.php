@extends('layouts.app')

@section('mainClass', 'menu-main')

@section('content')
    @include('templates.carta.default.public-content', ['showMenuPrice' => false])
@endsection
