@extends('layouts.app')
@section('navAttrb')
navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')
    <iframe src="/PDFViwer/web/viewer.html?file={{asset('storage/'.$carta->URLPDF)}}" style="height: 68vh; width: 98vw;"></iframe>
@endsection
