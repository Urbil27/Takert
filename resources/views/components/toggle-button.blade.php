{{-- Sends a single boolean field to a PATCH endpoint. --}}
@props(['action', 'field', 'value'])

<form method="POST" action="{{ $action }}" class="d-inline">
    @csrf
    @method('PATCH')
    <input type="hidden" name="{{ $field }}" value="{{ $value ? 1 : 0 }}">
    <button type="submit" {{ $attributes->merge(['class' => 'btn']) }}>{{ $slot }}</button>
</form>
