@if (! empty($providers) && count($providers) !== 0)
    <div class="sf-auth__or"><span>{{ request()->routeIs('login') ? trans('user::auth.or_continue_with') : trans('user::auth.or_sign_up_with') }}</span></div>
    <div class="sf-auth__social">
        @if (setting('google_login_enabled'))
            <a href="{{ route('login.redirect', ['provider' => 'google']) }}" class="sf-btn sf-btn--ghost"><i class="fa-brands fa-google"></i> Google</a>
        @endif
        @if (setting('facebook_login_enabled'))
            <a href="{{ route('login.redirect', ['provider' => 'facebook']) }}" class="sf-btn sf-btn--ghost"><i class="fa-brands fa-facebook-f"></i> Facebook</a>
        @endif
    </div>
@endif
