@extends('layouts.app')

@section('mainClass', 'menu-main')

@section('content')
    @include('templates.card.default.publicContent', ['showMenuPrice' => false])
@endsection
