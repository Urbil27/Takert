{{-- Province + municipality pickers (INE codes), populated by pselect.js. --}}
@props(['selectClass' => 'form-select'])

@once
    @push('head')
        <script defer src="https://cdn.jsdelivr.net/npm/pselect.js@4.0.1/dist/pselect.min.js"></script>
    @endpush
@endonce

<div data-province-select {{ $attributes }}>
    <div class="mb-3">
        <label class="form-label" for="province_id">{{ __('Province') }}</label>
        <select name="province_id" id="province_id" class="{{ $selectClass }}" data-province required></select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="municipality_id">{{ __('City') }}</label>
        <select name="municipality_id" id="municipality_id" class="{{ $selectClass }}" data-municipality required></select>
    </div>
</div>
