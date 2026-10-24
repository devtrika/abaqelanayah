{{-- Auth card shell: $title, $subtitle, $slot (form). --}}
<div class="sf-container">
    <div class="sf-auth">
        <aside class="sf-auth__side">
            <i class="fa-solid fa-spa"></i>
            <h2>{{ trans('website.auth_side_title') }}</h2>
            <p>{{ trans('website.auth_side_text') }}</p>
            <ul>
                <li><i class="fa-solid fa-certificate"></i> {{ trans('website.feature_original') }}</li>
                <li><i class="fa-solid fa-truck-fast"></i> {{ trans('website.feature_shipping') }}</li>
                <li><i class="fa-solid fa-shield-halved"></i> {{ trans('website.feature_payment') }}</li>
            </ul>
        </aside>

        <section class="sf-auth__card">
            <h1>{{ $title }}</h1>
            @isset($subtitle)<p class="sf-auth__sub">{{ $subtitle }}</p>@endisset

            @if (session('error'))
                <div class="sf-alert sf-alert--error mb-3">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="sf-alert sf-alert--success mb-3">{{ session('success') }}</div>
            @endif

            {{ $slot }}
        </section>
    </div>
</div>
