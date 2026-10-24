{{-- One product option. Field names match what CartItemController expects: options[id] / options[id][]. --}}
@php
    $multiple = in_array($option->type, ['multiple_select', 'checkbox', 'checkbox_custom']);
    $name = "options[{$option->id}]" . ($multiple ? '[]' : '');
@endphp

<div class="sf-option" data-option="{{ $option->id }}">
    <div class="sf-option__label">
        {{ $option->name }}
        @if ($option->is_required)<span class="text-danger">*</span>@endif
    </div>

    @switch($option->type)
        @case('dropdown')
        @case('select')
        @case('multiple_select')
            <select name="{{ $name }}" class="form-select" @if ($option->type === 'multiple_select') multiple @endif>
                @unless ($option->type === 'multiple_select')
                    <option value="">{{ trans('website.choose') }}</option>
                @endunless
                @foreach ($option->values as $value)
                    <option value="{{ $value->id }}">{{ $value->label }} {!! strip_tags($value->formattedPriceForProduct($product, FOR_SELECT_OPTION)) !!}</option>
                @endforeach
            </select>
            @break

        @case('radio')
        @case('radio_custom')
        @case('checkbox')
        @case('checkbox_custom')
            <div class="sf-chips">
                @foreach ($option->values as $value)
                    <label class="sf-chip-input">
                        <input type="{{ $multiple ? 'checkbox' : 'radio' }}" name="{{ $name }}" value="{{ $value->id }}">
                        <span>{{ $value->label }} <small>{!! strip_tags($value->formattedPriceForProduct($product)) !!}</small></span>
                    </label>
                @endforeach
            </div>
            @break

        @case('textarea')
            <textarea name="{{ $name }}" class="form-control" rows="3"></textarea>
            @break

        @case('date')
            <input type="date" name="{{ $name }}" class="form-control">
            @break

        @case('date_time')
            <input type="datetime-local" name="{{ $name }}" class="form-control">
            @break

        @case('time')
            <input type="time" name="{{ $name }}" class="form-control">
            @break

        @default
            <input type="text" name="{{ $name }}" class="form-control">
    @endswitch

    <div class="sf-option__error" data-error-for="options.{{ $option->id }}" hidden></div>
</div>
