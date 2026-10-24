let mix = require('laravel-mix');

// Storefront bundle (legacy Vue components, being replaced by Blade + Alpine).
mix.js('resources/assets/storefront/src/public/js/app.js', 'public/custom-theme/js/main.js')
    .sourceMaps(true, 'source-map');

mix.sass('resources/custom-theme/css/main.scss', 'public/custom-theme/css/main.css')
    .sourceMaps(true, 'source-map')
    .options({ processCssUrls: false });
