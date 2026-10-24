<script>
    window.FleetCart = {
        version: '{{ fleetcart_version() }}',
        csrfToken: '{{ csrf_token() }}',
        baseUrl: '{{ url('/') }}',
        rtl: {{ is_rtl() ? 'true' : 'false' }},
        langs: {},
        data: {},
        errors: {},
        selectize: [],
    };

    FleetCart.langs['admin::admin.buttons.delete'] = '{{ trans('admin::admin.buttons.delete') }}';
    FleetCart.langs['media::media.file_manager.title'] = '{{ trans('media::media.file_manager.title') }}';
    FleetCart.langs['media::messages.image_has_been_added'] = '{{ trans('media::messages.image_has_been_added') }}';
</script>

@stack('globals')

@routes

<script>
    // The compiled admin scripts were written for Ziggy 0.x, where route(name)
    // returned an object with url(). Ziggy 2 returns a plain string.
    (function (ziggyRoute) {
        window.route = function () {
            var result = ziggyRoute.apply(this, arguments);

            if (typeof result !== 'string') {
                return result;
            }

            var url = new String(result);
            url.url = function () { return result; };

            return url;
        };
    })(window.route);
</script>
