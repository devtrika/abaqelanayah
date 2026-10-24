<!DOCTYPE html>
<html>
    <head>
        <base href="{{ url('/') }}">
        <meta charset="UTF-8">

        <title>
            @yield('title') 
        </title>

        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

        @foreach ($assets->allCss() as $css)
            <link media="all" type="text/css" rel="stylesheet" href="{{ v($css) }}">
        @endforeach
        <link rel="stylesheet" href="{{ v(asset('modules/admin/css/skin.css')) }}">

        @include('admin.partials.globals')
    </head>

    <body class="clearfix">
        <div class="login-page">
            @include('admin.partials.notification')

            @yield('content')
        </div>

        @foreach ($assets->allJs() as $js)
            <script src="{{ v($js) }}"></script>
        @endforeach
    </body>
</html>
