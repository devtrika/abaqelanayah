<?php

namespace App\Http\ViewComposers;

use App\Events\CollectingAssets;
use App\Support\Asset\Pipeline\AssetPipeline;

class AssetsComposer
{
    /**
     * The instance of AssetPipeline.
     *
     * @var \App\Support\Asset\Pipeline\AssetPipeline
     */
    private $assetPipeline;

    /**
     * Create a new composer instance.
     *
     * @param \App\Support\Asset\Pipeline\AssetPipeline $assetPipeline
     */
    public function __construct(AssetPipeline $assetPipeline)
    {
        $this->assetPipeline = $assetPipeline;
    }

    /**
     * Bind data to the view.
     *
     * @param \Illuminate\View\View $view
     * @return void
     */
    public function compose($view)
    {
        event(new CollectingAssets($this->assetPipeline));

        $view->with('assets', $this->assetPipeline);
    }
}
