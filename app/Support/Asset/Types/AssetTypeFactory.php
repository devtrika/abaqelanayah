<?php

namespace App\Support\Asset\Types;

use InvalidArgumentException;

class AssetTypeFactory
{
    /**
     * @param $asset
     * @return \App\Support\Asset\Types\AssetType
     *
     * @throws \InvalidArgumentException
     */
    public function make($asset)
    {
        $typeClass = 'App\Support\Asset\Types\\' . ucfirst(key($asset)) . 'Asset';

        if (! class_exists($typeClass)) {
            throw new InvalidArgumentException("Asset Type Class [{$typeClass}] not found");
        }

        return new $typeClass(
            $asset[key($asset)]
        );
    }
}
