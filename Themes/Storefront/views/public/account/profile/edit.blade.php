@extends('public.account.layout')

@section('title', trans('storefront::account.pages.my_profile'))

@section('account_breadcrumb')
<li class="active">{{ trans('storefront::account.pages.my_profile') }}</li>
@endsection

@section('panel')
<div class="panel mb-4">
    <div class="panel-header">
        <h4>{{ trans('storefront::account.pages.my_profile') }}</h4>
    </div>

    <div class="panel-body">
        <div class="my-profile">
            <form method="POST" action="{{ route('account.profile.update') }}">
                @csrf
                @method('put')

                <div class="row">
                    <div class="col-md-9">
                        <div class="form-group floating-input">
                            <input type="text" name="first_name" value="{{ old('first_name', $account->first_name) }}" id="first-name" class="form-control" placeholder=" ">

                            <label for="first-name">
                                {{ trans('storefront::account.profile.first_name') }}<span>*</span>
                            </label>
                            @error('first_name')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="text" name="last_name" value="{{ old('last_name', $account->last_name) }}" id="last-name" class="form-control" placeholder=" ">

                            <label for="last-name">
                                {{ trans('storefront::account.profile.last_name') }}<span>*</span>
                            </label>
                            @error('last_name')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group floating-input">
                            <input type="text" name="email" value="{{ old('email', $account->email) }}" disabled="disabled" id="email" class="form-control" placeholder=" ">

                            <label for="email">
                                {{ trans('checkout::attributes.customer_email') }}<span>*</span>
                            </label>
                            @error('email')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group floating-input">
                            <input type="text" maxlength="13" name="phone" value="{{ old('phone', $account->phone) }}" disabled="disabled" id="phone" class="form-control" placeholder=" ">

                            <label for="phone">
                                {{ trans('checkout::attributes.customer_phone') }}<span>*</span>
                            </label>
                            @error('phone')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="text" name="birthday"  value="{{ old('birthday', $account->birthday) }}" id="birthday" class="form-control">
                            <label for="birthday">
                                {{ trans('checkout::attributes.birthday') }} <span>*</span>
                            </label>
                            @error('birthday')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="password" name="password" id="password" class="form-control" placeholder=" ">

                            <label for="password">
                                {{ trans('storefront::account.profile.password') }}
                            </label>
                            @error('password')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group floating-input">
                            <input type="password" name="password_confirmation" id="confirm-password" class="form-control" placeholder=" ">

                            <label for="confirm-password">
                                {{ trans('storefront::account.profile.confirm_password') }}
                            </label>
                            @error('password_confirmation')
                            <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group floating-input">
                            <textarea name="floor" id="floor" class="form-control">
                                {{ old('floor', $account->floor) }}
                            </textarea>
                            <label for="floor">
                                {{ trans('checkout::attributes.floor') }}
                            </label>
                        </div>
                    </div>





                </div>

                <button type="submit" class="btn btn-lg btn-black" data-loading>
                    {{ trans('storefront::account.profile.save_changes') }}
                </button>
            </form>
        </div>
    </div>
</div>


@endsection

@push('scripts')
{{-- datepicker --}}
<script src="https://cdn.jsdelivr.net/npm/vanillajs-datepicker@1.0/dist/js/datepicker-full.min.js"></script>
<script>
$(document).ready(function () {
    debugger
    changecity();
});

function changecity() {
    var city = document.getElementById('city').value;
    var $options = $('#region')
            .val('')
            .find('option')
            .remove();
    $("#region").append($('#p-nhb-back option[data-val="' + city + '"],[data-val=""]'));
    $("#region").val('{!! $account["region"] !!}');
}

</script>
@endpush
