<?php

namespace App\Listeners;

use App\Models\Product;
use App\Models\ProductAttributeValue;

class SaveProductAttributes
{
    /**
     * Handle the event.
     *
     * @param \App\Models\Product $product
     * @return void
     */
    public function handle($product)
    {
        $this->deleteProductAttributes($product);
        $this->createProductAttributes($product);
    }

    /**
     * Delete all product attributes associated with the given product.
     *
     * @param \App\Models\Product $product
     * @return void
     */
    private function deleteProductAttributes($product)
    {
        $product->attributes()->delete();
    }

    /**
     * Create product attributes for the given product.
     *
     * @param \App\Models\Product $product
     * @return void
     */
    private function createProductAttributes($product)
    {
        $productAttributeValues = [];

        foreach (request('attributes', []) as $attribute) {
            $productAttribute = $product->attributes()->create([
                'attribute_id' => $attribute['attribute_id'],
            ]);

            foreach ($attribute['values'] as $valueId) {
                $productAttributeValues[] = [
                    'product_attribute_id' => $productAttribute->id,
                    'attribute_value_id' => $valueId,
                ];
            }
        }

        $this->createProductAttributeValues($productAttributeValues);
    }

    /**
     * Create the given product attribute values.
     *
     * @param array $productAttributeValues
     * @return void
     */
    private function createProductAttributeValues($productAttributeValues)
    {
        ProductAttributeValue::insert($productAttributeValues);
    }
}
