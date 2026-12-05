@props(['action', 'confirm' => __('This action cannot be undone. Continue?')])

<form method="POST" action="{{ $action }}" data-confirm="{{ $confirm }}" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="submit" {{ $attributes->merge(['class' => 'btn btn-danger']) }}>{{ $slot }}</button>
</form>
