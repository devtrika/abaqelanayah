@extends('website.layout')

@section('title', trans('user::auth.reset_password'))

@section('content')
    <!-- <section class="form-wrap register-wrap">
        <div class="container">
            <div class="form-wrap-inner register-wrap-inner">
                <h2>{{ trans('user::auth.reset_password') }}</h2>

                <form method="POST" action="{{ route('reset.complete.post', [$user->email, $code]) }}">
                    @csrf

                    <div class="form-group">
                        <label for="new-password">
                            {{ trans('user::attributes.users.new_password') }}<span>*</span>
                        </label>

                        <input type="password" name="new_password" class="form-control" id="new-password">

                        @error('new_password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="confirm-new-password">
                            {{ trans('user::attributes.users.confirm_new_password') }}<span>*</span>
                        </label>

                        <input type="password" name="new_password_confirmation" class="form-control" id="confirm-new-password">

                        @error('new_password_confirmation')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-reset-password" data-loading>
                        {{ trans('user::auth.submit') }}
                    </button>
                </form>
            </div>
        </div>
    </section> -->

    <section class="form-wrap register-wrap flex-grow-1 m-0 py-5 d-flex align-items-center bg-light">
        <div class="container">
            <div class="form-wrap-inner register-wrap-inner card py-3">
                <h3 class="text-left mb-4">{{ trans('user::auth.reset_password') }}</h3>

                <form method="POST" action="{{ route('reset.complete.post', [$user->email, $code]) }}">
                    @csrf

                    <div class="form-group floating-input mt-2">
                        <input type="password" name="new_password" class="form-control" placeholder=" " id="new-password">

                        <label for="new-password">
                            {{ trans('user::attributes.users.new_password') }}<span>*</span>
                        </label>

                        @error('new_password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group floating-input">
                        <input type="password" name="new_password_confirmation" class="form-control" placeholder=" " id="confirm-new-password">

                        <label for="confirm-new-password">
                            {{ trans('user::attributes.users.confirm_new_password') }}<span>*</span>
                        </label>
                        @error('new_password_confirmation')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="text-center mb-1">
                        <button type="submit" class="btn btn-outline-black rounded px-5" data-loading>
                            {{ trans('user::auth.submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
