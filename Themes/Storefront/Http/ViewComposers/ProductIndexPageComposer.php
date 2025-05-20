<?php

namespace Themes\Storefront\Http\ViewComposers;

use Modules\Support\Money;
use Modules\Product\Entities\Product;
use Modules\Category\Entities\Category;
use Illuminate\Support\Facades\Cookie;

class ProductIndexPageComposer {

    /**
     * Bind data to the view.
     *
     * @param \Illuminate\View\View $view
     * @return void
     */
    public function compose($view) {
        $view->with([
            'categories' => $this->categories(),
            'maxPrice' => $this->maxPrice(),
            'maxPrices' => $this->maxPrices(),
            'latestProducts' => $this->latestProducts(),
        ]);
    }

    private function categories() {
        return Category::tree();
    }

    private function maxPrice() {
        $valid = false;

        if (auth()->check()) {
            $valid = \Modules\Brand\Entities\BrandUser::where('user_id', \auth()->user()['id'])->whereNull('deleted_at')->first();
        }
        $partnershipcode = Cookie::get('partnershipcode');

        if ((($valid && $valid['status'] == '1')||$partnershipcode))
            return Money::inDefaultCurrency(Product::where('is_bundle', '!=', 1)->max('special_price'))
                            ->convertToCurrentCurrency()
                            ->ceil()
                            ->amount();

        if (setting('enabled_special_price'))
            return Money::inDefaultCurrency(Product::where('is_bundle', '!=', 1)->max('special_price'))
                            ->convertToCurrentCurrency()
                            ->ceil()
                            ->amount();

        return Money::inDefaultCurrency(Product::where('is_bundle', '!=', 1)->max('price'))
                        ->convertToCurrentCurrency()
                        ->ceil()
                        ->amount();
    }

    private function latestProducts() {
        return Product::forCard()->take(5)->latest()->get()->map->clean();
    }

    private function maxPrices() {
        $valid = false;

        if (auth()->check()) {
            $valid = \Modules\Brand\Entities\BrandUser::where('user_id', \auth()->user()['id'])->whereNull('deleted_at')->first();
        }
                $partnershipcode = Cookie::get('partnershipcode');

        if ((($valid && $valid['status'] == '1')||$partnershipcode))
            return Money::inDefaultCurrency(Product::where('is_bundle', 1)->max('special_price'))
                            ->convertToCurrentCurrency()
                            ->ceil()
                            ->amount();
        if (setting('enabled_special_price'))
            return Money::inDefaultCurrency(Product::where('is_bundle', 1)->max('special_price'))
                            ->convertToCurrentCurrency()
                            ->ceil()
                            ->amount();

        return Money::inDefaultCurrency(Product::where('is_bundle', 1)->max('price'))
                        ->convertToCurrentCurrency()
                        ->ceil()
                        ->amount();
    }

}
