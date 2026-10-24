<?php

namespace App\Http\Controllers\Admin;

use Excel;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\BrandTranslation;
use App\Imports\BrandUserImport;
use App\Models\ProductTranslation;
use Illuminate\Support\Facades\DB;
use App\Models\CategoryTranslation;

/**
 * Bulk create / update products from an Excel sheet (admin products page).
 *
 * Columns (first row is a header and is skipped):
 * A reference number (match key) | B barcode (SKU) | C name | D price | E special price
 * F quantity | G main category ("All" = every category) | H sub category | I brand
 */
class ProductImportController
{
    const COLUMNS = ['serialnumber', 'sku', 'name', 'price', 'special_price', 'qty', 'category', 'sub_category', 'brand'];

    private $categories = [];

    public function store(Request $request)
    {
        $request->validate([
            'importproducts' => 'required|file|mimes:xlsx,xls,csv,txt|max:20480',
        ], [], ['importproducts' => trans('product_import.file')]);

        ini_set('max_execution_time', 3000);

        $import = new BrandUserImport();
        Excel::import($import, $request->file('importproducts'));

        $summary = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];

        foreach ($import->rows->skip(1) as $index => $cells) {
            $row = $this->row($cells);

            if ($row['serialnumber'] === '' && $row['name'] === '') {
                $summary['skipped']++;

                continue;
            }

            try {
                DB::transaction(function () use ($row, &$summary) {
                    $summary[$this->importRow($row) ? 'created' : 'updated']++;
                });
            } catch (\Throwable $e) {
                report($e);

                $summary['errors'][] = trans('product_import.row_failed', ['row' => $index + 1, 'ref' => $row['serialnumber'] ?: $row['name']]);
            }
        }

        return back()->with('product_import', $summary);
    }

    /**
     * A CSV template with the expected header row and one example line.
     */
    public function template()
    {
        $rows = [
            trans('product_import.columns'),
            ['10001', '6281234567890', 'منتج تجريبي 250 مل', '50', '45', '20', 'العناية بالبشرة', 'غسول', 'لوميير'],
        ];

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            foreach ($rows as $row) {
                fputcsv($out, $row);
            }

            fclose($out);
        }, 'products-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function row($cells)
    {
        $values = collect($cells)->values();

        return collect(self::COLUMNS)->mapWithKeys(function ($column, $i) use ($values) {
            return [$column => trim((string) ($values[$i] ?? ''))];
        })->all();
    }

    /**
     * Create or update one product. Returns true when it was created.
     */
    private function importRow(array $row)
    {
        $product = $row['serialnumber'] !== ''
            ? Product::withTrashed()->where('serialnumber', $row['serialnumber'])->first()
            : null;

        $created = ! $product;

        if ($created) {
            $product = new Product();
            $product->slug = 'product-' . $this->randomSlug();
        }

        $product->deleted_at = null;

        if ($row['price'] !== '') {
            $product->price = $row['price'];
        }

        $sellingPrice = $row['special_price'] !== '' ? $row['special_price'] : ($row['price'] !== '' ? $row['price'] : $product->getAttributes()['price'] ?? null);

        if ($sellingPrice !== null && $sellingPrice !== '') {
            $product->special_price = $sellingPrice;
            $product->selling_price = $sellingPrice;
        }

        $qty = $row['qty'] !== '' ? max(0, (int) $row['qty']) : 0;
        $product->qty = $qty;
        $product->in_stock = $qty > 0 ? '1' : '0';
        $product->manage_stock = '1';
        $product->is_active = '1';

        if ($row['serialnumber'] !== '') {
            $product->serialnumber = $row['serialnumber'];
        }

        if ($row['sku'] !== '') {
            $product->sku = $row['sku'];
        }

        $product->save();

        if ($row['name'] !== '') {
            $translation = ProductTranslation::where('product_id', $product->id)->where('locale', 'ar')->first() ?? new ProductTranslation();
            $translation->product_id = $product->id;
            $translation->locale = 'ar';
            $translation->name = $row['name'];
            $translation->description = $translation->exists && $translation->description ? $translation->description : $row['name'];
            $translation->save();
        }

        if ($row['brand'] !== '') {
            $product->brand_id = $this->brandId($row['brand']);
            $product->save();
        }

        $this->attachCategories($product->id, $row);

        return $created;
    }

    private function brandId($name)
    {
        $existing = BrandTranslation::where('locale', 'ar')->where('name', $name)->first();

        if ($existing) {
            return $existing->brand_id;
        }

        $brand = new Brand();
        $brand->is_active = 1;
        $brand->slug = 'brand-' . $this->randomSlug();
        $brand->save();

        $translation = new BrandTranslation();
        $translation->brand_id = $brand->id;
        $translation->locale = 'ar';
        $translation->name = $name;
        $translation->save();

        return $brand->id;
    }

    private function attachCategories($productId, array $row)
    {
        if (in_array(strtolower($row['category']), ['all'], true)) {
            foreach (CategoryTranslation::where('locale', 'ar')->pluck('category_id')->unique() as $categoryId) {
                $this->linkCategory($productId, $categoryId);
            }

            return;
        }

        $mainId = null;

        if ($row['category'] !== '') {
            $mainId = $this->categoryId($row['category']);
            $this->linkWithParents($productId, $mainId);
        }

        if ($row['sub_category'] !== '' && ! in_array(strtolower($row['sub_category']), ['false'], true)) {
            $this->linkWithParents($productId, $this->categoryId($row['sub_category'], $mainId));
        }
    }

    private function categoryId($name, $parentId = null)
    {
        $key = $name . '|' . $parentId;

        if (isset($this->categories[$key])) {
            return $this->categories[$key];
        }

        $existing = CategoryTranslation::where('locale', 'ar')->where('name', $name)->first();

        if ($existing) {
            return $this->categories[$key] = $existing->category_id;
        }

        $category = new Category();
        $category->parent_id = $parentId;
        $category->is_searchable = 1;
        $category->is_active = 1;
        $category->position = (Category::max('position') ?? -1) + 1;
        $category->slug = 'categories-' . $this->randomSlug();
        $category->save();

        $translation = new CategoryTranslation();
        $translation->category_id = $category->id;
        $translation->locale = 'ar';
        $translation->name = $name;
        $translation->save();

        return $this->categories[$key] = $category->id;
    }

    /**
     * Link the product to the category and up to three of its parents.
     */
    private function linkWithParents($productId, $categoryId)
    {
        for ($depth = 0; $categoryId && $depth < 4; $depth++) {
            $this->linkCategory($productId, $categoryId);
            $categoryId = Category::whereKey($categoryId)->value('parent_id');
        }
    }

    private function linkCategory($productId, $categoryId)
    {
        DB::table('product_categories')->insertOrIgnore([
            'product_id' => $productId,
            'category_id' => $categoryId,
        ]);
    }

    private function randomSlug()
    {
        $number = '';

        for ($i = 0; $i < 20; $i++) {
            $number .= mt_rand(0, 9);
        }

        return $number;
    }
}
