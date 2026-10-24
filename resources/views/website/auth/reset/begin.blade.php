@extends('website.layout')

@section('title', trans('user::auth.reset_password'))

@section('content')
    <section class="form-wrap register-wrap flex-grow-1 m-0 py-5 d-flex align-items-center bg-light">
        <div class="container">
            <div class="form-wrap-inner register-wrap-inner card py-4">
                <h2 class="text-left mb-3">{{ trans('user::auth.reset_password') }}</h2>
                <p class="text-muted mb-4">{{ trans('user::auth.enter_email') }}</p>

                <form method="POST" action="{{ route('reset.post') }}">
                    @csrf

                    <div class="form-group floating-input mt-3">
                        <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-control" autofocus>
                        <label for="email">{{ trans('user::attributes.users.email') }}<span>*</span></label>

                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-outline-black rounded px-5 btn-reset-password" data-loading>
                            {{ trans('user::auth.submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
