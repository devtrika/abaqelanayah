<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

/**
 * Give a slug to every product saved without one. A product with an empty slug
 * cannot be linked to, and the listing page that shows it used to fail with
 * "Missing required parameter for [Route: products.show]".
 */
class FixEmptyProductSlugs extends Command
{
    protected $signature = 'products:fix-slugs {--dry-run : Only list the products}';

    protected $description = 'Generate a slug for products that have an empty slug';

    public function handle()
    {
        $products = Product::withoutGlobalScope('active')
            ->withTrashed()
            ->where(function ($query) {
                $query->whereNull('slug')->orWhere('slug', '');
            })
            ->get();

        if ($products->isEmpty()) {
            $this->info('No products with an empty slug.');

            return self::SUCCESS;
        }

        foreach ($products as $product) {
            if (! $this->option('dry-run')) {
                $product->setSlug();
                // Quietly: the saved hook would otherwise re-sync relations from the request.
                $product->saveQuietly();
            }

            $this->line("#{$product->id} {$product->name} => " . ($product->slug ?: '(dry run)'));
        }

        $this->info(($this->option('dry-run') ? 'Found ' : 'Fixed ') . $products->count() . ' product(s).');

        return self::SUCCESS;
    }
}
