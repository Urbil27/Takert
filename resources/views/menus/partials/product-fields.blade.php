{{-- Fields shared by the "create product" and "edit product" forms. --}}
@php($prefix = $product ? "product-{$product->id}" : "new-product-{$section->id}")
@php($selectedAllergens = $product?->allergens->modelKeys() ?? [])

<div class="mb-3">
    <label for="{{ $prefix }}-image" class="form-label">{{ __('Image') }}</label>
    <input id="{{ $prefix }}-image" type="file" name="image" accept="image/*" class="form-control">
</div>
<div class="mb-3">
    <label for="{{ $prefix }}-name" class="form-label">{{ __('Product name') }}</label>
    <input id="{{ $prefix }}-name" type="text" name="name" class="form-control" value="{{ $product?->name }}" maxlength="255" required>
</div>
<div class="mb-3">
    <label for="{{ $prefix }}-description" class="form-label">{{ __('Description or ingredients') }}</label>
    <textarea id="{{ $prefix }}-description" name="description" class="form-control" rows="4" maxlength="2000">{{ $product?->description }}</textarea>
</div>
@unless ($menu->isSetMenu())
    <div class="mb-3">
        <label for="{{ $prefix }}-price" class="form-label">{{ __('Price') }}</label>
        <input id="{{ $prefix }}-price" type="number" name="price" step="0.01" min="0" class="form-control" value="{{ $product?->price }}">
    </div>
@endunless
<fieldset>
    <legend class="form-label fs-6">{{ __('Allergen information') }}</legend>
    <div class="allergen-grid">
        @foreach ($allergens as $allergen)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="allergens[]" value="{{ $allergen->id }}"
                       id="{{ $prefix }}-allergen-{{ $allergen->code }}" @checked(in_array($allergen->id, $selectedAllergens))>
                <label class="form-check-label" for="{{ $prefix }}-allergen-{{ $allergen->code }}">{{ $allergen->label() }}</label>
            </div>
        @endforeach
    </div>
</fieldset>
