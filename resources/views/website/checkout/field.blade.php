{{-- Labeled input with an error slot. Errors are keyed with dots (billing.first_name). --}}
@php
    $id = 'f-' . str_replace(['[', ']'], ['-', ''], $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
@endphp
<label class="sf-field mb-0" for="{{ $id }}">
    <span class="sf-field__label">{{ $label }} @if (! empty($required))<span class="text-danger">*</span>@endif</span>
    <input
        id="{{ $id }}"
        type="{{ $type ?? 'text' }}"
        name="{{ $name }}"
        value="{{ $value ?? '' }}"
        class="form-control"
        {!! $attrs ?? '' !!}
    >
    <span class="sf-option__error d-block" data-error-for="{{ $errorKey }}" hidden></span>
</label>
