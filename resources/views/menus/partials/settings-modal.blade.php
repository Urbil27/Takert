<x-modal id="menu-settings-modal" :title="__('Edit menu')">
    <div class="modal-body">
        <form id="menu-settings-form" method="POST" action="{{ route('menus.update', $menu) }}">
            @csrf
            @method('PATCH')
            <div class="mb-3">
                <label for="menu-name" class="form-label">{{ __('Change the menu name') }}</label>
                <input id="menu-name" type="text" name="name" class="form-control" value="{{ $menu->name }}" maxlength="255" required>
            </div>
            @if ($menu->isSetMenu())
                <div class="mb-3">
                    <label for="menu-price" class="form-label">{{ __('Set menu price') }}</label>
                    <input id="menu-price" type="number" name="price" step="0.01" min="0" class="form-control" value="{{ $menu->price }}">
                </div>
            @endif
        </form>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">{{ __('Close') }}</button>
        <button type="submit" form="menu-settings-form" class="btn btn-primary">{{ __('Save') }}</button>
        <x-toggle-button :action="route('menus.update', $menu)" field="is_published" :value="! $menu->is_published"
                         :class="$menu->is_published ? 'btn-outline-danger' : 'btn-success'">
            {{ $menu->is_published ? __('Unpublish menu') : __('Publish menu') }}
        </x-toggle-button>
        <x-delete-button :action="route('menus.destroy', $menu)">{{ __('Delete menu') }}</x-delete-button>
    </div>
</x-modal>
