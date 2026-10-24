<!DOCTYPE html>
<html lang="{{ locale() }}">
    <head>
        <base href="{{ url('/') }}">
        <meta charset="UTF-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>
            @yield('title') -  Admin
        </title>

        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

        @foreach ($assets->allCss() as $css)
            <link media="all" type="text/css" rel="stylesheet" href="{{ v($css) }}">
        @endforeach
        <link rel="stylesheet" href="{{ v(asset('modules/admin/css/skin.css')) }}">

        @stack('styles')

        @include('admin.partials.globals')
    </head>

    <body class="skin-blue sidebar-mini offcanvas clearfix {{ is_rtl() ? 'rtl' : 'ltr' }}">
        <div class="left-side"></div>

        @include('admin.partials.sidebar')

        <div class="wrapper">
            <div class="content-wrapper">
                @include('admin.partials.top_nav')

                <section class="content-header clearfix">
                    @yield('content_header')
                </section>

                <section class="content">
                    @include('admin.partials.notification')

                    @yield('content')
                </section>

                <div id="notification-toast"></div>
            </div>
        </div>

        @include('admin.partials.footer')

        @include('admin.partials.confirmation_modal')

        @foreach ($assets->allJs() as $js)
            <script src="{{ v($js) }}"></script>
        @endforeach

        @include('admin.partials.datatables_lang')

        @stack('scripts')
    </body>
</html>
