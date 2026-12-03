@extends('layouts.app')
@section('mainClass', 'workspace-main')
@section('content')
    <iframe class="document-frame" title="Carta {{ $carta->nombre }}" src="/PDFViwer/web/viewer.html?file={{asset('storage/'.$carta->URLPDF)}}"></iframe>
@endsection
