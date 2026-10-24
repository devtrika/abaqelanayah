{{-- Address fields for "billing" or "shipping" (same names the order request validates). --}}
<div class="row g-3">
    <div class="col-md-6">
        @include('website.checkout.field', ['name' => "{$prefix}[first_name]", 'label' => trans('website.first_name'), 'value' => $user->first_name ?? '', 'required' => true, 'attrs' => 'autocomplete=given-name'])
    </div>
    <div class="col-md-6">
        @include('website.checkout.field', ['name' => "{$prefix}[last_name]", 'label' => trans('website.last_name'), 'value' => $user->last_name ?? '', 'required' => true, 'attrs' => 'autocomplete=family-name'])
    </div>
    <div class="col-12">
        @include('website.checkout.field', ['name' => "{$prefix}[address_1]", 'label' => trans('website.address'), 'value' => $user->street ?? '', 'required' => true, 'attrs' => 'autocomplete=street-address'])
    </div>
    <div class="col-md-6">
        @include('website.checkout.field', ['name' => "{$prefix}[floor]", 'label' => trans('website.floor'), 'value' => $user->floor ?? ''])
    </div>
    <div class="col-md-6">
        @include('website.checkout.field', ['name' => "{$prefix}[address_2]", 'label' => trans('website.address_2')])
    </div>
    <div class="col-md-6">
        <label class="sf-field mb-0" for="f-{{ $prefix }}-country">
            <span class="sf-field__label">{{ trans('website.country') }} <span class="text-danger">*</span></span>
            <select id="f-{{ $prefix }}-country" name="{{ $prefix }}[country]" class="form-select">
                @foreach ($countries as $code => $name)
                    <option value="{{ $code }}" @selected($code === $defaultCountry)>{{ $name }}</option>
                @endforeach
            </select>
            <span class="sf-option__error d-block" data-error-for="{{ $prefix }}.country" hidden></span>
        </label>
    </div>
</div>
