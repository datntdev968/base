<div class="mb-3 position-relative">
    <input @if ($id) id="{{ $id }}" @endif
        @if ($name) name="{{ $name }}" @endif type="{{ $type ?? 'text' }}"
        class="{{ $class ?? 'form-control' }}" placeholder="{{ $placeholder ?? '' }}" value="{{ $value ?? '' }}"
        data-rules="{{ $rules ?? '' }}" data-attribute="{{ $attribute ?? '' }}"
        @if ($disabled) disabled @endif @if ($readonly) readonly @endif
        {{ $attributes }} />
    <small class="text-danger error-message mt-2"></small>
</div>
