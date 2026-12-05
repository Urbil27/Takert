@extends('layouts.app')

@section('title', $menu->name)

@section('content')
    {{-- pdf.js renders the document consistently on mobile browsers, which
         usually cannot display PDFs inside an iframe on their own. --}}
    <iframe class="document-frame"
            title="{{ __('Menu') }} {{ $menu->name }}"
            src="{{ asset('vendor/pdfjs/web/viewer.html') }}?file={{ urlencode($menu->pdfUrl()) }}"></iframe>
@endsection
