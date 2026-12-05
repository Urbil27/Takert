{{-- Header or footer note: preview card plus its edit modal. --}}
@php($modalId = str_replace('_', '-', $field).'-modal')

@if ($menu->{$field})
    <div class="carta-editor-note {{ $field === 'footer_note' ? 'carta-editor-note-bottom' : '' }}">
        <span>{{ $label }}</span>
        <p>{{ $menu->{$field} }}</p>
        <button type="button" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}" aria-label="{{ __('Edit') }} {{ $label }}"><i class="fas fa-pen" aria-hidden="true"></i></button>
    </div>
@else
    <button class="carta-editor-note carta-editor-note-empty" type="button" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
        <i class="fas fa-plus" aria-hidden="true"></i><span>{{ $addLabel }}</span>
    </button>
@endif

<x-modal :id="$modalId" :title="$label">
    <div class="modal-body">
        <form id="{{ $modalId }}-form" method="POST" action="{{ route('menus.update', $menu) }}">
            @csrf
            @method('PATCH')
            <label for="{{ $modalId }}-text" class="form-label">{{ __('Enter the text you want to display in the note.') }}</label>
            <textarea id="{{ $modalId }}-text" name="{{ $field }}" rows="8" maxlength="2000" class="form-control">{{ $menu->{$field} }}</textarea>
        </form>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">{{ __('Close') }}</button>
        <button type="submit" form="{{ $modalId }}-form" class="btn btn-primary">{{ __('Save') }}</button>
        @if ($menu->{$field})
            <form method="POST" action="{{ route('menus.update', $menu) }}" class="d-inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="{{ $field }}" value="">
                <button type="submit" class="btn btn-danger">{{ __('Delete notes') }}</button>
            </form>
        @endif
    </div>
</x-modal>
