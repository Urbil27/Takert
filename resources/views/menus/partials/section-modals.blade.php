<x-modal :id="'section-'.$section->id.'-modal'" :title="__('Edit section')">
    <div class="modal-body">
        <form id="section-{{ $section->id }}-form" method="POST" action="{{ route('sections.update', $section) }}">
            @csrf
            @method('PUT')
            <label for="section-{{ $section->id }}-name" class="form-label">{{ __('Change the section name') }}</label>
            <input id="section-{{ $section->id }}-name" type="text" name="name" class="form-control" value="{{ $section->name }}" maxlength="255" required>
        </form>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">{{ __('Close') }}</button>
        <button type="submit" form="section-{{ $section->id }}-form" class="btn btn-primary">{{ __('Save') }}</button>
        <x-delete-button :action="route('sections.destroy', $section)" :confirm="__('The section and all its products will be deleted. Continue?')">
            {{ __('Delete section') }}
        </x-delete-button>
    </div>
</x-modal>

<x-modal :id="'section-'.$section->id.'-new-product-modal'" :title="__('Create product')">
    <form method="POST" action="{{ route('products.store', $section) }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
            @include('menus.partials.product-fields', ['product' => null])
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">{{ __('Close') }}</button>
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
        </div>
    </form>
</x-modal>

@foreach ($section->products as $product)
    <x-modal :id="'product-'.$product->id.'-modal'" :title="__('Edit product')">
        <div class="modal-body">
            <form id="product-{{ $product->id }}-form" method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('menus.partials.product-fields')
            </form>

            <p class="form-label mt-3">{{ __('Other controls') }}</p>
            <div class="d-flex flex-wrap gap-2">
                <x-toggle-button :action="route('products.status', $product)" field="is_sold_out" :value="! $product->is_sold_out"
                                 :class="$product->is_sold_out ? 'btn-success' : 'btn-outline-danger'">
                    {{ $product->is_sold_out ? __('In stock') : __('Sold out') }}
                </x-toggle-button>
                <x-toggle-button :action="route('products.status', $product)" field="is_visible" :value="! $product->is_visible"
                                 :class="$product->is_visible ? 'btn-outline-danger' : 'btn-success'">
                    {{ $product->is_visible ? __('Hide') : __('Publish') }}
                </x-toggle-button>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">{{ __('Close') }}</button>
            <button type="submit" form="product-{{ $product->id }}-form" class="btn btn-primary">{{ __('Save') }}</button>
            <x-delete-button :action="route('products.destroy', $product)">{{ __('Delete product') }}</x-delete-button>
        </div>
    </x-modal>
@endforeach
