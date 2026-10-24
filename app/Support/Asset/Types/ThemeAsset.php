<?php

namespace App\Support\Asset\Types;


class ThemeAsset extends Asset implements AssetType
{
    private $path;

    public function __construct($path)
    {
        $this->path = $path;
    }

    public function url()
    {
        return $this->asset(
            theme_asset($this->path)
        );
    }
}
