<?php

namespace App\Models;

use App\Support\Money;
use App\Models\Tag;
use App\Models\File;
use App\Models\Brand;
use App\Models\TaxClass;
use App\Models\Option;
use App\Models\Review;
use App\Models\Model;
use App\Models\Concerns\HasMedia;
use App\Models\Concerns\HasMetaData;
use App\Support\Search\Searchable;
use App\Models\Category;
use App\Admin\ProductTable;
use App\Models\Concerns\Sluggable;
use App\Models\FlashSale;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ProductAttribute;
use Lang;
use Illuminate\Support\Facades\Cookie;

class Product extends Model {

    use Translatable,
        Searchable,
        Sluggable,
        HasMedia,
        HasMetaData,
        SoftDeletes;

    /**
     * The relations to eager load on every query.
     *
     * @var array
     */
    protected $with = ['translations'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'brand_id',
        'tax_class_id',
        'slug',
        'sku',
        'price',
        'special_price',
        'brand_price',
        'special_price_type',
        'special_price_start',
        'special_price_end',
        'selling_price',
        'manage_stock',
        'qty',
        'in_stock',
        'is_active',
        'new_from',
        'new_to',
        'is_bundle',
        'inmain',
        'orderlist',
        'compare',
        'banner',
        'model',
        'serialnumber',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'manage_stock' => 'boolean',
        'in_stock' => 'boolean',
        'is_active' => 'boolean',
        'special_price_start' => 'datetime',
        'special_price_end' => 'datetime',
        'new_from' => 'datetime',
        'new_to' => 'datetime',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'base_image', 'formatted_price', 'rating_percent', 'is_in_stock', 'is_out_of_stock',
        'is_new', 'has_percentage_special_price', 'special_price_percent',
    ];

    /**
     * The attributes that are translatable.
     *
     * @var array
     */
    protected $translatedAttributes = ['name', 'description', 'short_description'];

    /**
     * The attribute that will be slugged.
     *
     * @var string
     */
    protected $slugAttribute = 'name';

    /**
     * Perform any actions required after the model boots.
     *
     * @return void
     */
    protected static function booted() {
        static::saved(function ($product) {
            // The Excel import saves products without the product form fields;
            // syncing relations there would detach every category/tag/related product.
            if (!empty(request()->all()) && !request()->routeIs('admin.products.import')) {
                $product->saveRelations(request()->all());
            }
            if (empty($product->slug) && !empty($product->name)) {
                $product->slug = $product->returnslug();
            }
            $product->withoutEvents(function () use ($product) {
                $product->update(['selling_price' => $product->getSellingPrice()]);
            });
        });

        static::addActiveGlobalScope();
    }

    public function returnslug() {
        $number = '';
        for ($i = 0; $i < 20; $i++) {
            $number .= mt_rand(0, 9);
        }
        return $number;
    }

    public static function newArrivals($limit) {
        return static::forCard()
                        ->latest()
                        ->take($limit)
                        ->get();
    }

    public static function list($ids = []) {
        return static::select('id')
                        ->withName()
                        ->whereIn('id', $ids)
                        ->when(!empty($ids), function ($query) use ($ids) {
                            $idsString = collect($ids)->filter()->implode(',');

                            $query->orderByRaw("FIELD(id, {$idsString})");
                        })
                        ->get()
                        ->mapWithKeys(function ($product) {
                            return [$product->id => $product->name];
                        });
    }

    public function scopeForCard($query) {
        $query->withName()
                ->withBaseImage()
                ->withPrice()
                ->withCount('options')
                ->with('reviews')
                ->addSelect([
                    'products.id',
                    'products.slug',
                    'products.in_stock',
                    'products.manage_stock',
                    'products.qty',
                    'products.new_from',
                    'products.new_to',
                    'products.created_at', // مهم لو مش موجود
                ])
                ->orderByRaw("
            CASE 
                WHEN products.in_stock = 1 
                     AND (products.manage_stock = 0 
                          OR (products.manage_stock = 1 AND products.qty > 0))
                THEN 0
                ELSE 1
            END ASC
        ")
                ->orderBy('products.created_at', 'desc'); // الأحدث أولاً
    }

    public function scopeWithPrice($query) {

        $query->addSelect([
            'products.price',
            'products.special_price',
            'products.special_price_type',
            'products.selling_price',
            'products.special_price_start',
            'products.special_price_end',
        ]);
    }

    public function scopeWithName($query) {
        $query->with('translations:id,product_id,locale,name');
    }

    public function scopeWithBaseImage($query) {
        $query->with(['files' => function ($q) {
                $q->wherePivot('zone', 'base_image');
            }]);
    }

    public function brand() {
        return $this->belongsTo(Brand::class)->withDefault();
    }

    public function categories() {
        return $this->belongsToMany(Category::class, 'product_categories');
    }

    public function taxClass() {
        return $this->belongsTo(TaxClass::class)->withDefault();
    }

    public function tags() {
        return $this->belongsToMany(Tag::class, 'product_tags');
    }

    public function reviews() {
        return $this->hasMany(Review::class);
    }

    public function productColor() {
        return $this->hasMany(ProductColor::class);
    }

    public function attributes() {
        return $this->hasMany(ProductAttribute::class);
    }

    public function options() {
        return $this->belongsToMany(Option::class, 'product_options')
                        ->orderBy('position')
                        ->withTrashed();
    }

    public function relatedProducts() {
        return $this->belongsToMany(static::class, 'related_products', 'product_id', 'related_product_id');
    }

    public function upSellProducts() {
        return $this->belongsToMany(static::class, 'up_sell_products', 'product_id', 'up_sell_product_id');
    }

    public function crossSellProducts() {
        return $this->belongsToMany(static::class, 'cross_sell_products', 'product_id', 'cross_sell_product_id');
    }

    public function filter($filter) {
        return $filter->apply($this);
    }

    public function getPriceAttribute($price) {
        return Money::inDefaultCurrency($price);
    }

    public function getSpecialPriceAttribute($specialPrice) {

        if (!is_null($specialPrice)) {
            return Money::inDefaultCurrency($specialPrice);
        }
    }

    public function getSellingPriceAttribute($sellingPrice) {
        if (FlashSale::contains($this)) {
            $sellingPrice = FlashSale::pivot($this)->price->amount();
        }

        return Money::inDefaultCurrency($sellingPrice);
    }

    public function getTotalAttribute($total) {
//        return 22;
        return Money::inDefaultCurrency($total);
    }

    /**
     * Get the product's base image.
     *
     * @return \App\Models\File
     */
    public function getBaseImageAttribute() {
        return $this->files->where('pivot.zone', 'base_image')->first() ?: new File;
    }

    /**
     * Get product's additional images.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAdditionalImagesAttribute() {
        return $this->files
                        ->where('pivot.zone', 'additional_images')
                        ->sortBy('pivot.id');
    }

    public function getFormattedPriceAttribute() {

        return product_price_formatted($this);
    }

    public function getRatingPercentAttribute() {
        if ($this->relationLoaded('reviews')) {
            return $this->ratingPercent();
        }
    }

    public function getIsInStockAttribute() {
        return $this->isInStock();
    }

    public function getIsOutOfStockAttribute() {
        return $this->isOutOfStock();
    }

    public function getIsNewAttribute() {
        return $this->isNew();
    }

    public function getHasPercentageSpecialPriceAttribute() {
        return $this->hasPercentageSpecialPrice();
    }

    public function getSpecialPricePercentAttribute() {
        return $this->getSpecialPricePercent();
    }

    public function getAttributeSetsAttribute() {
        return $this->getAttribute('attributes')->groupBy('attributeSet');
    }

    public function url() {
        if (blank($this->slug)) {
            return route('products.index');
        }

        return route('products.show', ['slug' => $this->slug]);
    }

    public function isInStock() {
        if (FlashSale::contains($this)) {
            return FlashSale::remainingQty($this) > 0;
        }

        if ($this->manage_stock && $this->qty === 0) {
            return false;
        }

        return $this->in_stock;
    }

    public function isOutOfStock() {
        return !$this->isInStock();
    }

    public function outOfStock() {
        $this->update(['in_stock' => false]);
    }

    public function hasAnyAttribute() {
        return $this->getAttribute('attributes')->isNotEmpty();
    }

    public function hasAnyOption() {
        return $this->options->isNotEmpty();
    }

    public function getSellingPrice() {

        if ($this->hasSpecialPrice()) {
            return $this->getSpecialPrice();
        }

        return $this->price;
    }

    public function getSpecialPrice() {
        $specialPrice = $this->attributes['special_price'];

        if ($this->special_price_type === 'percent') {
            $discountedPrice = ($specialPrice / 100) * $this->attributes['price'];

            $specialPrice = $this->attributes['price'] - $discountedPrice;
        }

        if ($specialPrice < 0) {
            $specialPrice = 0;
        }
        return $specialPrice;
    }

    public function hasPercentageSpecialPrice() {
        return $this->hasSpecialPrice() && $this->special_price_type === 'percent';
    }

    public function getSpecialPricePercent() {
        if ($this->hasPercentageSpecialPrice()) {
            return round($this->special_price->amount(), 2);
        }
    }

    public function hasSpecialPrice() {
        if (is_null($this->special_price)) {
            return false;
        }

        if ($this->hasSpecialPriceStartDate() && $this->hasSpecialPriceEndDate()) {
            return $this->specialPriceStartDateIsValid() && $this->specialPriceEndDateIsValid();
        }

        if ($this->hasSpecialPriceStartDate()) {
            return $this->specialPriceStartDateIsValid();
        }

        if ($this->hasSpecialPriceEndDate()) {
            return $this->specialPriceEndDateIsValid();
        }

        return true;
    }

    private function hasSpecialPriceStartDate() {
        return !is_null($this->special_price_start);
    }

    private function hasSpecialPriceEndDate() {
        return !is_null($this->special_price_end);
    }

    private function specialPriceStartDateIsValid() {
        return today() >= $this->special_price_start;
    }

    private function specialPriceEndDateIsValid() {
        return today() <= $this->special_price_end;
    }

    public function ratingPercent() {
        return ($this->reviews->avg->rating / 5) * 100;
    }

    public function isNew() {
        if ($this->hasNewFromDate() && $this->hasNewToDate()) {
            return $this->newFromDateIsValid() && $this->newToDateIsValid();
        }

        if ($this->hasNewFromDate()) {
            return $this->newFromDateIsValid();
        }

        if ($this->hasNewToDate()) {
            return $this->newToDateIsValid();
        }

        return false;
    }

    private function hasNewFromDate() {
        return !is_null($this->new_from);
    }

    private function hasNewToDate() {
        return !is_null($this->new_to);
    }

    private function newFromDateIsValid() {
        return today() >= $this->new_from;
    }

    private function newToDateIsValid() {
        return today() <= $this->new_to;
    }

    public function relatedProductList() {
        return $this->relatedProducts()
                        ->withoutGlobalScope('active')
                        ->pluck('related_product_id');
    }

    public function upSellProductList() {
        return $this->upSellProducts()
                        ->withoutGlobalScope('active')
                        ->pluck('up_sell_product_id');
    }

    public function crossSellProductList() {
        return $this->crossSellProducts()
                        ->withoutGlobalScope('active')
                        ->pluck('cross_sell_product_id');
    }

    public static function findBySlug($slug) {
        return self::with([
                            'categories', 'tags', 'attributes.attribute.attributeSet',
                            'options', 'files', 'relatedProducts', 'upSellProducts',
                        ])
                        ->where('slug', $slug)
                        ->firstOrFail();
    }

    public function clean() {
        return array_except($this->toArray(), [
            'description',
            'short_description',
            'translations',
            'categories',
            'files',
            'is_active',
            'is_bundle',
            'in_stock',
            'brand_id',
            'tax_class',
            'tax_class_id',
            'viewed',
            'created_at',
            'updated_at',
            'deleted_at',
        ]);
    }

    /**
     * Get table data for the resource
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function table($request) {
        $query = $this->newQuery()
                ->withoutGlobalScope('active')
                ->withName()
                ->withBaseImage()
                ->withPrice()
                ->addSelect(['id', 'is_active', 'is_bundle', 'inmain', 'created_at', 'sku', 'model', 'serialnumber'])
                ->when($request->has('except'), function ($query) use ($request) {
            $query->whereNotIn('id', explode(',', $request->except));
        });

        return new ProductTable($query);
    }

    /**
     * Save associated relations for the product.
     *
     * @param array $attributes
     * @return void
     */
    public function saveRelations($attributes = []) {
        $this->categories()->sync(array_get($attributes, 'categories', []));
        $this->tags()->sync(array_get($attributes, 'tags', []));
        $this->upSellProducts()->sync(array_get($attributes, 'up_sells', []));
        $this->crossSellProducts()->sync(array_get($attributes, 'cross_sells', []));
        $this->relatedProducts()->sync(array_get($attributes, 'related_products', []));
    }

    /**
     * Get the indexable data array for the product.
     *
     * @return array
     */
    public function toSearchableArray() {

        // MySQL Full-Text search handles indexing automatically.
        if (config('scout.driver') === 'mysql') {
            return [];
        }

        $translations = $this->translations()
                ->withoutGlobalScope('locale')
                ->get(['name', 'description', 'short_description']);

        return ['id' => $this->id, 'translations' => $translations];
    }

    public function searchTable() {
        return 'product_translations';
    }

    public function searchKey() {
        return 'product_id';
    }

    public function searchColumns() {
        return ['name'];
    }
}
