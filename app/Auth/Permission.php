<?php

namespace App\Auth;

use App\Support\Modules;

class Permission
{
    /**
     * Get the permissions from all the enabled modules.
     *
     * @return array
     */
    public static function all()
    {
        return static::getEnabledModulePermissions() + static::getActiveThemePermissions();
    }

    /**
     * Get enabled module permissions.
     *
     * @return array
     */
    private static function getEnabledModulePermissions()
    {
        $permissions = [];

        foreach (Modules::all() as $name => $alias) {
            $config = config("fleetcart.modules.{$alias}.permissions");

            if (! is_null($config)) {
                $permissions[$name] = $config;
            }
        }

        return $permissions;
    }

    /**
     * Get active theme permissions.
     *
     * @return array
     */
    private static function getActiveThemePermissions()
    {
        $permissions = config('fleetcart.themes.storefront.permissions');

        if (is_null($permissions)) {
            return [];
        }

        return [Modules::THEME => $permissions];
    }

    /**
     * Prepare given permissions.
     *
     * @param array $permissions
     * @return string
     */
    public static function prepare(array $permissions)
    {
        $preparedPermissions = [];

        foreach ($permissions as $name => $value) {
            if (is_null($value) || is_bool($value)) {
                $preparedPermissions[$name] = $value;

                continue;
            }

            if (! is_null(static::value($value))) {
                $preparedPermissions[$name] = static::value($value);
            }
        }

        return json_encode($preparedPermissions);
    }

    /**
     * Get the permission value.
     *
     * @param $permission
     * @return bool|null
     */
    protected static function value($permission)
    {
        if ($permission === '1') {
            return true;
        }

        if ($permission === '-1') {
            return false;
        }
    }
}
