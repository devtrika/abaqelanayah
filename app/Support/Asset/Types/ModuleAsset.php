<?php

namespace App\Support\Asset\Types;


class ModuleAsset extends Asset implements AssetType
{
    private $path;

    public function __construct($path)
    {
        $this->path = $path;
    }

    public function url()
    {
        return $this->asset(
            module_asset($this->path)
        );
    }
}
