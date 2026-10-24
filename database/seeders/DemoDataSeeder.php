<?php

namespace Database\Seeders;

use RuntimeException;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use App\Models\Setting;

/**
 * Replaces the catalog in a LOCAL database with clean demo data.
 *
 * It wipes products, categories, brands, orders, customers and media rows,
 * then creates demo ones with generated images saved the same way the app
 * saves uploads (public_storage disk → public/storage/media).
 *
 * Refuses to run outside the local environment.
 *
 *   php artisan db:seed --class=Database\\Seeders\\DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    private const PRODUCT = 'App\\Models\\Product';
    private const CATEGORY = 'App\\Models\\Category';
    private const BRAND = 'App\\Models\\Brand';

    private const WIPE = [
        'products', 'product_translations', 'product_categories', 'product_attributes', 'product_attribute_values',
        'product_options', 'product_tags', 'product_color', 'related_products', 'up_sell_products', 'cross_sell_products',
        'collection_products', 'collections', 'collection_translations', 'coupon_products', 'coupon_categories',
        'flash_sales', 'flash_sale_translations', 'flash_sale_products', 'flash_sale_product_orders',
        'brand_prices', 'brand_users', 'reviews', 'wish_lists', 'search_terms',
        'orders', 'order_products', 'order_product_options', 'order_product_option_values', 'order_taxes', 'transactions',
        'categories', 'category_translations', 'attribute_categories', 'brands', 'brand_translations',
        'files', 'entity_files', 'meta_data', 'meta_data_translations',
        'sliders', 'slider_translations', 'slider_slides', 'slider_slide_translations',
        'coupons', 'coupon_translations', 'tags', 'tag_translations',
        'options', 'option_translations', 'option_values', 'option_value_translations',
        'attributes', 'attribute_translations', 'attribute_values', 'attribute_value_translations',
        'attribute_sets', 'attribute_set_translations',
        'menus', 'menu_translations', 'menu_items', 'menu_item_translations',
        'persistences', 'throttle', 'reminders',
    ];

    private $adminId;
    private $mediaDir;
    private $font;
    private $fontBold;

    public function run()
    {
        if (! app()->environment('local')) {
            throw new RuntimeException('DemoDataSeeder only runs in the local environment.');
        }

        $this->adminId = DB::table('users')->where('email', env('TEST_ADMIN_EMAIL'))->value('id')
            ?? DB::table('users')->orderBy('id')->value('id');
        $this->mediaDir = public_path('storage/media');
        $this->font = $this->findFont(['Arial.ttf', 'Helvetica.ttc']);
        $this->fontBold = $this->findFont(['Arial Bold.ttf', 'Arial.ttf']);

        File::ensureDirectoryExists($this->mediaDir);

        $this->wipe();

        $brands = $this->seedBrands();
        $categories = $this->seedCategories();
        $productIds = $this->seedProducts($categories, $brands);
        $this->seedCustomer();
        $this->seedStorefrontSettings($categories, $productIds);

        Cache::flush();

        $this->command->info(sprintf('Seeded %d categories, %d brands, %d products.', count($categories), count($brands), count($productIds)));
    }

    private function wipe()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach (self::WIPE as $table) {
            if (DB::getSchemaBuilder()->hasTable($table)) {
                DB::table($table)->truncate();
            }
        }

        DB::table('user_roles')->where('user_id', '!=', $this->adminId)->delete();
        DB::table('activations')->where('user_id', '!=', $this->adminId)->delete();
        DB::table('users')->where('id', '!=', $this->adminId)->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        foreach (File::files($this->mediaDir) as $file) {
            File::delete($file);
        }
    }

    private function seedBrands()
    {
        $brands = [
            ['Lumière', 'لوميير', '#f6d365', '#fda085'],
            ['Aura Care', 'أورا كير', '#a1c4fd', '#c2e9fb'],
            ['Nordic Skin', 'نورديك سكين', '#d4fc79', '#96e6a1'],
            ['Velvet', 'فيلفت', '#fbc2eb', '#a6c1ee'],
            ['Oud Royal', 'عود رويال', '#3a1c71', '#d76d77'],
            ['PureLeaf', 'بيور ليف', '#84fab0', '#8fd3f4'],
            ['Silk & Co', 'سيلك آند كو', '#ffecd2', '#fcb69f'],
            ['Glow Lab', 'جلو لاب', '#fddb92', '#d1fdff'],
        ];

        $ids = [];

        foreach ($brands as $i => [$en, $ar, $c1, $c2]) {
            $id = DB::table('brands')->insertGetId([
                'slug' => Str::slug($en),
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->translate('brand_translations', 'brand_id', $id, ['en' => ['name' => $en], 'ar' => ['name' => $ar]]);
            $this->attach($this->image("brand-{$id}", 400, 400, $c1, $c2, 'logo', $en), self::BRAND, $id, 'logo');

            $ids[] = $id;
        }

        return $ids;
    }

    private function seedCategories()
    {
        $tree = [
            ['skin-care', 'Skin Care', 'العناية بالبشرة', '#ffd6e0', '#ffeef3', [
                ['Cleansers', 'غسول الوجه'], ['Moisturizers', 'مرطبات'], ['Serums', 'سيروم'], ['Sunscreen', 'واقي الشمس'],
            ]],
            ['hair-care', 'Hair Care', 'العناية بالشعر', '#d7f3ff', '#eefaff', [
                ['Shampoo', 'شامبو'], ['Conditioner', 'بلسم'], ['Hair Oils', 'زيوت الشعر'],
            ]],
            ['fragrances', 'Fragrances', 'العطور', '#e9ddff', '#f6f1ff', [
                ['Women', 'عطور نسائية'], ['Men', 'عطور رجالية'], ['Oud & Musk', 'عود ومسك'],
            ]],
            ['makeup', 'Makeup', 'المكياج', '#ffe1cc', '#fff3ea', [
                ['Lips', 'الشفاه'], ['Eyes', 'العيون'], ['Face', 'الوجه'],
            ]],
            ['body-care', 'Body Care', 'العناية بالجسم', '#dcf7e3', '#f0fcf3', [
                ['Body Lotion', 'لوشن الجسم'], ['Shower Gel', 'جل الاستحمام'], ['Deodorant', 'مزيل العرق'],
            ]],
            ['mens-care', 'Men\'s Care', 'العناية بالرجل', '#dfe6ee', '#f1f4f8', [
                ['Shaving', 'الحلاقة'], ['Beard Care', 'العناية باللحية'],
            ]],
            ['baby-care', 'Baby Care', 'العناية بالطفل', '#fff4c2', '#fffbe6', [
                ['Baby Bath', 'استحمام الطفل'], ['Diapers', 'حفاضات'],
            ]],
            ['devices', 'Beauty Devices', 'أجهزة العناية', '#ffe9a8', '#fff6d6', [
                ['Hair Dryers', 'مجففات الشعر'], ['Trimmers', 'ماكينات الحلاقة'],
            ]],
        ];

        $categories = [];

        foreach ($tree as $position => [$slug, $en, $ar, $c1, $c2, $children]) {
            $parentId = $this->category($slug, null, $position, $en, $ar);
            $this->attach($this->image("category-{$parentId}", 300, 300, $c1, $c2, 'category', $en), self::CATEGORY, $parentId, 'logo');

            $childIds = [];

            foreach ($children as $childPosition => [$childEn, $childAr]) {
                $childIds[] = $this->category($slug . '-' . Str::slug($childEn), $parentId, $childPosition, $childEn, $childAr);
            }

            $categories[] = ['id' => $parentId, 'slug' => $slug, 'en' => $en, 'ar' => $ar, 'colors' => [$c1, $c2], 'children' => $childIds];
        }

        return $categories;
    }

    private function category($slug, $parentId, $position, $en, $ar)
    {
        $id = DB::table('categories')->insertGetId([
            'parent_id' => $parentId,
            'slug' => $slug,
            'position' => $position,
            'is_searchable' => 1,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->translate('category_translations', 'category_id', $id, ['en' => ['name' => $en], 'ar' => ['name' => $ar]]);

        return $id;
    }

    private function seedProducts(array $categories, array $brands)
    {
        $catalog = [
            'skin-care' => [
                ['Hydrating Facial Cleanser', 'غسول مرطب للوجه', 89], ['Vitamin C Brightening Serum', 'سيروم فيتامين سي للتفتيح', 149],
                ['Daily Moisturizer SPF 30', 'مرطب يومي بعامل حماية 30', 119], ['Hyaluronic Acid Serum', 'سيروم حمض الهيالورونيك', 135],
                ['Gentle Exfoliating Toner', 'تونر مقشر لطيف', 79], ['Night Repair Cream', 'كريم إصلاح ليلي', 169],
                ['Invisible Sunscreen SPF 50', 'واقي شمس شفاف SPF 50', 99], ['Clay Purifying Mask', 'ماسك الطين المنقي', 65],
                ['Eye Contour Gel', 'جل محيط العين', 89], ['Micellar Cleansing Water', 'ماء ميسيلار منظف', 55],
            ],
            'hair-care' => [
                ['Argan Oil Shampoo', 'شامبو بزيت الأرغان', 59], ['Keratin Repair Conditioner', 'بلسم الكيراتين المصلح', 62],
                ['Anti-Hair Fall Serum', 'سيروم ضد تساقط الشعر', 119], ['Nourishing Hair Oil', 'زيت مغذي للشعر', 75],
                ['Curl Defining Cream', 'كريم تحديد الكيرلي', 69], ['Deep Hydration Hair Mask', 'ماسك ترطيب عميق للشعر', 85],
                ['Dry Shampoo Spray', 'بخاخ شامبو جاف', 49], ['Scalp Care Tonic', 'تونيك العناية بفروة الرأس', 95],
            ],
            'fragrances' => [
                ['Velvet Rose Eau de Parfum', 'عطر فيلفت روز', 329], ['Royal Oud Intense', 'عطر عود رويال إنتنس', 459],
                ['White Musk Mist', 'رذاذ المسك الأبيض', 89], ['Citrus Fresh Cologne', 'كولونيا الحمضيات المنعشة', 199],
                ['Amber Night Perfume', 'عطر عنبر الليل', 289], ['Oud & Saffron Oil', 'زيت العود والزعفران', 239],
                ['Vanilla Blossom', 'عطر زهرة الفانيليا', 259], ['Black Leather Pour Homme', 'عطر بلاك ليذر للرجال', 349],
            ],
            'makeup' => [
                ['Matte Liquid Lipstick', 'أحمر شفاه سائل مطفي', 69], ['Volume Mascara', 'ماسكارا مكثفة', 79],
                ['Silk Foundation', 'كريم أساس حريري', 139], ['Nude Eyeshadow Palette', 'باليت ظلال عيون نيود', 159],
                ['Lip Gloss Shine', 'ملمع شفاه لامع', 45], ['Setting Spray', 'بخاخ تثبيت المكياج', 89],
                ['Waterproof Eyeliner', 'آيلاينر مقاوم للماء', 55], ['Blush Duo', 'أحمر خدود ثنائي', 75],
            ],
            'body-care' => [
                ['Shea Butter Body Lotion', 'لوشن الجسم بزبدة الشيا', 65], ['Coconut Shower Gel', 'جل استحمام بجوز الهند', 39],
                ['Coffee Body Scrub', 'مقشر الجسم بالقهوة', 59], ['48h Deodorant Stick', 'مزيل عرق 48 ساعة', 35],
                ['Hand Cream Trio', 'ثلاثي كريم اليدين', 79], ['Body Oil Glow', 'زيت الجسم المضيء', 89],
            ],
            'mens-care' => [
                ['Precision Shaving Foam', 'رغوة حلاقة دقيقة', 29], ['Beard Growth Oil', 'زيت نمو اللحية', 69],
                ['After Shave Balm', 'بلسم ما بعد الحلاقة', 49], ['Men Face Wash Charcoal', 'غسول وجه للرجال بالفحم', 45],
                ['Beard Styling Balm', 'بلسم تصفيف اللحية', 55],
            ],
            'baby-care' => [
                ['Tear-Free Baby Shampoo', 'شامبو أطفال بدون دموع', 35], ['Baby Lotion Calendula', 'لوشن أطفال بالأذريون', 42],
                ['Gentle Baby Wipes', 'مناديل أطفال لطيفة', 19], ['Diaper Rash Cream', 'كريم التسلخات', 38],
            ],
            'devices' => [
                ['Ionic Hair Dryer 2200W', 'مجفف شعر أيوني 2200 واط', 399], ['Cordless Beard Trimmer', 'ماكينة تشذيب اللحية لاسلكية', 249],
                ['Ceramic Hair Straightener', 'مكواة شعر سيراميك', 299], ['Facial Cleansing Brush', 'فرشاة تنظيف الوجه', 189],
                ['Heated Curling Wand', 'جهاز تجعيد الشعر', 229],
            ],
        ];

        $ids = [];
        $n = 0;

        foreach ($categories as $category) {
            foreach ($catalog[$category['slug']] ?? [] as $i => [$en, $ar, $price]) {
                $n++;
                $brandId = $brands[$n % count($brands)];
                $special = $n % 3 === 0 ? round($price * 0.8) : null;
                $outOfStock = $n % 17 === 0;

                $id = DB::table('products')->insertGetId([
                    'brand_id' => $brandId,
                    'slug' => Str::slug($en),
                    'price' => $price,
                    'special_price' => $special ?? $price,
                    'special_price_type' => 'fixed',
                    'selling_price' => $special ?? $price,
                    'sku' => 'DEMO-' . str_pad($n, 4, '0', STR_PAD_LEFT),
                    'manage_stock' => 0,
                    'in_stock' => $outOfStock ? 0 : 1,
                    'is_active' => 1,
                    'is_bundle' => 0,
                    'viewed' => random_int(0, 500),
                    'new_from' => $n % 5 === 0 ? now()->subDay() : null,
                    'new_to' => $n % 5 === 0 ? now()->addMonth() : null,
                    'created_at' => now()->subMinutes(200 - $n),
                    'updated_at' => now(),
                ]);

                $description = '<p>' . e($ar) . ' — منتج أصلي بجودة عالية، مناسب للاستخدام اليومي ويمنحك نتيجة واضحة من أول استخدام.</p>'
                    . '<ul><li>مكونات آمنة ومختبرة</li><li>مناسب لجميع الأنواع</li><li>عبوة عملية سهلة الاستخدام</li></ul>';

                $this->translate('product_translations', 'product_id', $id, [
                    'en' => ['name' => $en, 'description' => '<p>' . e($en) . ' — premium quality for your daily routine.</p>', 'short_description' => 'Premium quality, everyday use.'],
                    'ar' => ['name' => $ar, 'description' => $description, 'short_description' => 'جودة عالية للاستخدام اليومي.'],
                ]);

                $child = $category['children'][$i % count($category['children'])];
                DB::table('product_categories')->insert([
                    ['product_id' => $id, 'category_id' => $category['id']],
                    ['product_id' => $id, 'category_id' => $child],
                ]);

                [$c1, $c2] = $category['colors'];
                $this->attach($this->image("product-{$id}", 800, 800, $c1, $c2, 'product', $en, $n), self::PRODUCT, $id, 'base_image');

                $ids[] = $id;
            }
        }

        return $ids;
    }

    private function seedCustomer()
    {
        $customerRole = DB::table('role_translations')->where('name', 'العميل')->value('role_id')
            ?? DB::table('roles')->orderByDesc('id')->value('id');

        $id = DB::table('users')->insertGetId([
            'first_name' => 'Demo',
            'last_name' => 'Customer',
            'email' => 'customer@fleetcart.test',
            'password' => bcrypt(Str::random(24)),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('user_roles')->insert(['user_id' => $id, 'role_id' => $customerRole, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('activations')->insert(['user_id' => $id, 'code' => Str::random(32), 'completed' => 1, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
    }

    private function seedStorefrontSettings(array $categories, array $productIds)
    {
        $hero = [];

        foreach ([['#111111', '#3a3a3a', 'Glow every day'], ['#ffdd04', '#ffb800', 'New arrivals'], ['#fbc2eb', '#a6c1ee', 'Fragrance week']] as $i => [$c1, $c2, $text]) {
            $hero[] = $this->image('hero-' . ($i + 1), 1600, 600, $c1, $c2, 'banner', $text);
        }

        $sliderId = DB::table('sliders')->insertGetId([
            'speed' => 1000, 'autoplay' => 1, 'autoplay_speed' => 5000, 'fade' => 0, 'dots' => 1, 'arrows' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->translate('slider_translations', 'slider_id', $sliderId, ['en' => ['name' => 'Home'], 'ar' => ['name' => 'الرئيسية']]);

        foreach ($hero as $position => $fileId) {
            $slideId = DB::table('slider_slides')->insertGetId([
                'slider_id' => $sliderId,
                'options' => json_encode([]),
                'call_to_action_url' => url('products'),
                'open_in_new_window' => 0,
                'position' => $position,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->translate('slider_slide_translations', 'slider_slide_id', $slideId, [
                'en' => ['file_id' => $fileId], 'ar' => ['file_id' => $fileId],
            ]);
        }

        $banner1 = $this->image('banner-two-1', 1200, 500, '#ffd6e0', '#ffeef3', 'banner', 'Skin care essentials');
        $banner2 = $this->image('banner-two-2', 1200, 500, '#d7f3ff', '#a1c4fd', 'banner', 'Hair care picks');
        $bannerWide = $this->image('banner-one', 1600, 400, '#141414', '#3d3d3d', 'banner', 'Up to 20% off');

        $catId = function ($slug) use ($categories) {
            return collect($categories)->firstWhere('slug', $slug)['id'];
        };

        $plain = [
            'storefront_slider' => $sliderId,
            'storefront_primary_menu' => null,
            'storefront_category_menu' => null,
            'storefront_product_tabs_1_section_enabled' => 1,
            'storefront_product_grid_section_enabled' => 1,
            'storefront_product_tabs_2_section_enabled' => 1,
            'storefront_two_column_banners_enabled' => 1,
            'storefront_one_column_banner_enabled' => 1,
            'storefront_two_column_banners_1_call_to_action_url' => url('categories/skin-care/products'),
            'storefront_two_column_banners_1_open_in_new_window' => 0,
            'storefront_two_column_banners_2_call_to_action_url' => url('categories/hair-care/products'),
            'storefront_two_column_banners_2_open_in_new_window' => 0,
            'storefront_one_column_banner_call_to_action_url' => url('products'),
            'storefront_one_column_banner_open_in_new_window' => 0,
        ];

        $tabs = [
            'storefront_product_tabs_1_section_tab_1' => ['latest_products', null, null, 10, 'وصل حديثاً', 'New arrivals'],
            'storefront_product_tabs_1_section_tab_2' => ['custom_products', null, array_slice($productIds, 0, 10), 10, 'الأكثر مبيعاً', 'Best sellers'],
            'storefront_product_tabs_1_section_tab_3' => ['category_products', $catId('fragrances'), null, 10, 'العطور', 'Fragrances'],
            'storefront_product_tabs_1_section_tab_4' => ['category_products', $catId('makeup'), null, 10, 'المكياج', 'Makeup'],
            'storefront_product_grid_section_tab_1' => ['category_products', $catId('skin-care'), null, 10, 'العناية بالبشرة', 'Skin care'],
            'storefront_product_grid_section_tab_2' => ['category_products', $catId('hair-care'), null, 10, 'العناية بالشعر', 'Hair care'],
            'storefront_product_grid_section_tab_3' => ['category_products', $catId('body-care'), null, 10, 'العناية بالجسم', 'Body care'],
            'storefront_product_grid_section_tab_4' => ['category_products', $catId('devices'), null, 10, 'الأجهزة', 'Devices'],
            'storefront_product_tabs_2_section_tab_1' => ['category_products', $catId('mens-care'), null, 10, 'للرجال', 'For men'],
            'storefront_product_tabs_2_section_tab_2' => ['category_products', $catId('baby-care'), null, 10, 'للأطفال', 'For kids'],
            'storefront_product_tabs_2_section_tab_3' => ['category_products', $catId('fragrances'), null, 10, 'هدايا', 'Gifts'],
            'storefront_product_tabs_2_section_tab_4' => ['latest_products', null, null, 10, 'جديدنا', 'Latest'],
        ];

        $translatable = ['ar' => [], 'en' => []];

        foreach ($tabs as $prefix => [$type, $category, $products, $limit, $ar, $en]) {
            $plain["{$prefix}_product_type"] = $type;
            $plain["{$prefix}_category_id"] = $category;
            $plain["{$prefix}_products"] = $products;
            $plain["{$prefix}_products_limit"] = $limit;
            $translatable['ar']["{$prefix}_title"] = $ar;
            $translatable['en']["{$prefix}_title"] = $en;
        }

        foreach (['ar', 'en'] as $locale) {
            $translatable[$locale] += [
                'storefront_two_column_banners_1_file_id' => $banner1,
                'storefront_two_column_banners_2_file_id' => $banner2,
                'storefront_one_column_banner_file_id' => $bannerWide,
                'storefront_product_tabs_2_section_title' => $locale === 'ar' ? 'تسوق حسب الفئة' : 'Shop by need',
            ];
        }

        Setting::setMany($plain);

        foreach ($translatable as $locale => $values) {
            app()->setLocale($locale);
            Setting::setMany(['translatable' => $values]);
        }

        app()->setLocale(config('app.locale'));
    }

    private function translate($table, $foreignKey, $id, array $locales)
    {
        foreach ($locales as $locale => $values) {
            DB::table($table)->insert([$foreignKey => $id, 'locale' => $locale] + $values);
        }
    }

    private function attach($fileId, $entityType, $entityId, $zone)
    {
        DB::table('entity_files')->insert([
            'file_id' => $fileId,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'zone' => $zone,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Generate a PNG with GD, store it like an upload and return its files.id.
     */
    private function image($name, $width, $height, $from, $to, $style, $label, $seed = 0)
    {
        $img = imagecreatetruecolor($width, $height);
        [$r1, $g1, $b1] = sscanf($from, '#%02x%02x%02x');
        [$r2, $g2, $b2] = sscanf($to, '#%02x%02x%02x');

        for ($y = 0; $y < $height; $y++) {
            $t = $y / max(1, $height - 1);
            $color = imagecolorallocate($img, (int) ($r1 + ($r2 - $r1) * $t), (int) ($g1 + ($g2 - $g1) * $t), (int) ($b1 + ($b2 - $b1) * $t));
            imageline($img, 0, $y, $width, $y, $color);
        }

        imageantialias($img, true);
        $dark = ($r1 * 299 + $g1 * 587 + $b1 * 114) / 1000 < 110;
        $ink = $dark ? imagecolorallocate($img, 255, 255, 255) : imagecolorallocate($img, 20, 20, 20);
        $soft = imagecolorallocatealpha($img, 255, 255, 255, 60);

        if ($style === 'product') {
            $this->drawBottle($img, $width, $height, $seed);
            $this->text($img, 22, $width / 2, $height - 70, $ink, $this->shorten($label, 26), true);
        } elseif ($style === 'banner') {
            imagefilledellipse($img, (int) ($width * 0.82), (int) ($height * 0.5), (int) ($height * 1.1), (int) ($height * 1.1), $soft);
            imagefilledellipse($img, (int) ($width * 0.92), (int) ($height * 0.15), (int) ($height * 0.5), (int) ($height * 0.5), $soft);
            $this->text($img, (int) ($height / 7), (int) ($width * 0.08), (int) ($height * 0.55), $ink, $label, false, true);
        } else {
            imagefilledellipse($img, (int) ($width / 2), (int) ($height / 2), (int) ($width * 0.62), (int) ($width * 0.62), $soft);
            $this->text($img, (int) ($width / 4.2), $width / 2, $height / 2 + $width / 9, $ink, strtoupper(mb_substr($label, 0, 1)), true, true);
        }

        $filename = Str::random(40) . '.png';
        $path = "{$this->mediaDir}/{$filename}";
        imagepng($img, $path, 6);
        imagedestroy($img);

        return DB::table('files')->insertGetId([
            'user_id' => $this->adminId,
            'filename' => "{$name}.png",
            'disk' => 'public_storage',
            'path' => "media/{$filename}",
            'extension' => 'png',
            'mime' => 'image/png',
            'size' => (string) filesize($path),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function drawBottle($img, $w, $h, $seed)
    {
        $palette = [[20, 20, 20], [255, 255, 255], [255, 221, 4], [214, 109, 119], [58, 28, 113], [31, 157, 85]];
        [$r, $g, $b] = $palette[$seed % count($palette)];
        $body = imagecolorallocate($img, $r, $g, $b);
        $cap = imagecolorallocate($img, 40, 40, 40);
        $shine = imagecolorallocatealpha($img, 255, 255, 255, 85);
        $shadow = imagecolorallocatealpha($img, 0, 0, 0, 105);
        $label = imagecolorallocatealpha($img, 255, 255, 255, 30);

        $cx = (int) ($w / 2);
        $bw = (int) ($w * (0.26 + ($seed % 3) * 0.04));
        $top = (int) ($h * 0.24);
        $bottom = (int) ($h * 0.78);

        imagefilledellipse($img, $cx, $bottom + 8, (int) ($bw * 1.5), 36, $shadow);
        imagefilledrectangle($img, $cx - (int) ($bw / 2), $top + 40, $cx + (int) ($bw / 2), $bottom - 20, $body);
        imagefilledellipse($img, $cx, $top + 40, $bw, 80, $body);
        imagefilledellipse($img, $cx, $bottom - 20, $bw, 40, $body);
        imagefilledrectangle($img, $cx - (int) ($bw / 5), $top - 40, $cx + (int) ($bw / 5), $top + 10, $cap);
        imagefilledrectangle($img, $cx - (int) ($bw / 3), $top + 120, $cx + (int) ($bw / 3), $top + 230, $label);
        imagefilledrectangle($img, $cx - (int) ($bw / 2) + 18, $top + 50, $cx - (int) ($bw / 2) + 34, $bottom - 40, $shine);
    }

    private function text($img, $size, $x, $y, $color, $text, $center = false, $bold = false)
    {
        $font = $bold ? $this->fontBold : $this->font;

        if (! $font) {
            imagestring($img, 5, (int) $x, (int) $y, $text, $color);

            return;
        }

        if ($center) {
            $box = imagettfbbox($size, 0, $font, $text);
            $x -= ($box[2] - $box[0]) / 2;
        }

        imagettftext($img, $size, 0, (int) $x, (int) $y, $color, $font, $text);
    }

    private function shorten($text, $max)
    {
        return mb_strlen($text) > $max ? rtrim(mb_substr($text, 0, $max - 1)) . '…' : $text;
    }

    private function findFont(array $names)
    {
        foreach (['/System/Library/Fonts/Supplemental', '/System/Library/Fonts', '/usr/share/fonts/truetype/dejavu'] as $dir) {
            foreach ($names as $name) {
                if (is_file("{$dir}/{$name}")) {
                    return "{$dir}/{$name}";
                }
            }
        }

        foreach (glob('/usr/share/fonts/truetype/dejavu/DejaVuSans*.ttf') ?: [] as $file) {
            return $file;
        }

        return null;
    }
}
