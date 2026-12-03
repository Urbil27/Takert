@extends('layouts.app')
@section('mainClass', 'workspace-main')
@section('content')

    <div class="container">
        <div class="row">
            <a href="/delete-menu/{{$menu->id}}"><button type="button" class="btn btn-danger">{{ __('Delete menu') }}</button></a>
            @if($menu->is_active)
                <a href="/disable-menu/{{$menu->id}}"><button type="button" class="btn btn-danger">{{ __('Unpublish menu') }}</button></a>
            @else
                <a href="/enable-menu/{{$menu->id}}"><button type="button" class="btn btn-success">{{ __('Publish menu') }}</button></a>
            @endif
        </div>
    </div>
<iframe class="document-frame" title="{{ __('Menu') }} {{ $menu->name }}" src="{{asset('storage/'.$menu->pdf_url)}}"></iframe>



@endsection
