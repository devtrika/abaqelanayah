{{-- Auth form input with server-side validation error. --}}
<label class="sf-field" for="auth-{{ $name }}">
    <span class="sf-field__label">{{ $label }}</span>
    <span class="sf-input {{ $errors->has($name) ? 'is-invalid' : '' }}">
        <i class="fa-solid {{ $icon }}"></i>
        <input
            id="auth-{{ $name }}"
            type="{{ $type ?? 'text' }}"
            name="{{ $name }}"
            value="{{ ($type ?? 'text') === 'password' ? '' : old($name, $value ?? '') }}"
            {!! $attrs ?? '' !!}
        >
        @if (($type ?? '') === 'password')
            <button type="button" class="sf-input__toggle" data-toggle-password aria-label="{{ trans('website.show_password') }}"><i class="fa-regular fa-eye"></i></button>
        @endif
    </span>
    @error($name)<span class="sf-option__error d-block">{{ $message }}</span>@enderror
</label>
