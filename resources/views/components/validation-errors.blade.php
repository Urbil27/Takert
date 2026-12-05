@props(['bag' => 'default'])

@if ($errors->getBag($bag)->any())
    <div {{ $attributes->merge(['class' => 'alert alert-danger']) }} role="alert">
        <ul class="mb-0">
            @foreach ($errors->getBag($bag)->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
