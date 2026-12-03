@extends('layouts.app')
@section('mainClass', 'workspace-main')
@section('content')
    <iframe class="document-frame" title="{{ __('Menu') }} {{ $menu->name }}" src="/PDFViwer/web/viewer.html?file={{asset('storage/'.$menu->pdf_url)}}"></iframe>
@endsection
