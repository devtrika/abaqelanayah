let mix = require('laravel-mix');
// let glob = require('glob');
// let WebpackShellPlugin = require('webpack-shell-plugin');

// require('laravel-mix-merge-manifest');

// let configs = glob.sync('{./Modules/*/webpack.mix.js,./Themes/*/webpack.mix.js}');

// if (process.env.module !== undefined) {
//     let module = process.env.module.charAt(0).toUpperCase() + process.env.module.slice(1);

//     configs = [`./Modules/${module}/webpack.mix.js`];
// }

// if (process.env.theme !== undefined) {
//     let theme = process.env.theme.charAt(0).toUpperCase() + process.env.theme.slice(1);

//     configs = [`./Themes/${theme}/webpack.mix.js`];
// }

// mix.setPublicPath('./')
//     .options({ processCssUrls: false })
//     .mergeManifest();

// let onBuildExit = [];

// configs.forEach(config => {
//     require(config);

//     let module = config.match(/Modules\/(\w+?)\//);
//     let theme = config.match(/Themes\/(\w+?)\//);

//     if (module !== null) {
//         onBuildExit.push(`php artisan module:publish ${module[1]}`);
//     }

//     if (theme !== null) {
//         onBuildExit.push(`php artisan stylist:publish ${theme[1]}`);
//     }
// });

// custom theme
// mix.webpackConfig({
//     externals: {
//         // require("jquery") is external and available
//         //  on the global var jQuery
//         "jquery": "jQuery"
//     }
// });

// mix.js('resources/custom-theme/js/main.js', 'public/custom-theme/js/main.js').sourceMaps(true, 'source-map');
mix.js('Themes/Storefront/resources/assets/public/js/app.js', 'public/custom-theme/js/main.js').sourceMaps(true, 'source-map');
mix.sass('resources/custom-theme/css/main.scss', 'public/custom-theme/css/main.css').sourceMaps(true, 'source-map').options({
    processCssUrls: false
});;