<?php

namespace App\Http\ViewComposers;

use App\Http\Controllers\Website\ProductGridController;
use App\Http\Controllers\Website\TabProductController;
use App\Storefront\Banner;
use App\Storefront\Feature;
use App\Models\Brand;
use Illuminate\Support\Collection;
use App\Models\Slider;
use Illuminate\Support\Facades\Cache;
use App\Models\Category;

class HomePageComposer
{
    /**
     * Bind data to the view.
     *
     * @param \Illuminate\View\View $view
     * @return void
     */
    public function compose($view)
    {
        $view->with([
            'slider' => Slider::findWithSlides(setting('storefront_slider')),
            'twoColumnBanners' => $this->twoColumnBanners(),
            'threeColumnBanners' => $this->threeColumnBanners(),
            'oneColumnBanner' => $this->oneColumnBanner(),
            'categoryTree' => Category::tree()->where('is_active', true)->values(),
            'tabsOne' => $this->cachedSection('storefront_product_tabs_1_section', function ($n) {
                return app(TabProductController::class)->index(1, $n);
            }),
            'gridTabs' => $this->cachedSection('storefront_product_grid_section', function ($n) {
                return app(ProductGridController::class)->index($n);
            }),
            'tabsTwo' => $this->cachedSection('storefront_product_tabs_2_section', function ($n) {
                return app(TabProductController::class)->index(2, $n);
            }),
        ]);
    }

    /**
     * Product sections are the heaviest part of the home page; keep them for a few minutes.
     */
    private function cachedSection($prefix, $products)
    {
        $key = "home_section.{$prefix}." . locale() . '.' . currency();

        return Cache::remember($key, now()->addMinutes(10), function () use ($prefix, $products) {
            return $this->productSection($prefix, $products);
        });
    }







    private function twoColumnBanners()
    {
        if (setting('storefront_two_column_banners_enabled')) {
            return Banner::getTwoColumnBanners();
        }
    }


    private function threeColumnBanners()
    {
        if (setting('storefront_three_column_banners_enabled')) {
            return Banner::getThreeColumnBanners();
        }
    }


    private function oneColumnBanner()
    {
        if (setting('storefront_one_column_banner_enabled')) {
            return Banner::getOneColumnBanner();
        }
    }

    /**
     * Tabs of a home product section with their products, skipping empty tabs.
     *
     * @param string $prefix
     * @param \Closure $products
     * @return \Illuminate\Support\Collection
     */
    private function productSection($prefix, $products)
    {
        if (! setting("{$prefix}_enabled")) {
            return collect();
        }

        return Collection::times(4, function ($number) use ($prefix, $products) {
            $type = setting("{$prefix}_tab_{$number}_product_type");

            if (is_null($type)) {
                return null;
            }

            $title = setting("{$prefix}_tab_{$number}_title");

            if (! $title && $type === 'category_products') {
                $title = optional(Category::find(setting("{$prefix}_tab_{$number}_category_id")))->name;
            }

            return [
                'key' => "{$prefix}_{$number}",
                'title' => $title ?: trans('website.products'),
                'products' => collect($products($number))->take(12),
            ];
        })->filter(function ($tab) {
            return $tab && $tab['products']->isNotEmpty();
        })->values();
    }
}
