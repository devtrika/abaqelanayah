<?php

/*
 * Resolve old FleetCart class names (Modules\*, Themes\*, FleetCart\*) that may
 * still be stored in sessions, cache or queued jobs from before the restructure.
 */
spl_autoload_register(function ($class) {
    static $legacy;

    if (! preg_match('/^(Modules|Themes|FleetCart)\\\\/', $class)) {
        return;
    }

    $legacy = $legacy ?? require __DIR__ . '/../Support/legacy_classes.php';

    if (isset($legacy[$class]) && class_exists($legacy[$class])) {
        class_alias($legacy[$class], $class);
    }
});

if (! function_exists('theme_asset')) {
    /**
     * URL of a published storefront asset (public/themes/storefront/...).
     *
     * @param string $path
     * @return string
     */
    function theme_asset($path)
    {
        return asset('themes/storefront/' . ltrim($path, '/'));
    }
}

if (! function_exists('module_asset')) {
    /**
     * URL of a published admin asset given as "alias:path" (public/modules/alias/path).
     *
     * @param string $path
     * @return string
     */
    function module_asset($path)
    {
        [$alias, $file] = explode(':', $path, 2);

        return asset("modules/{$alias}/" . ltrim($file, '/'));
    }
}
