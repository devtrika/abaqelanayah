<?php

namespace Modules\Product\Entities;

use Modules\Support\Eloquent\Model;

class ProductColor extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'product_color';

    protected $fillable = ['product_id', 'color', 'product_url'];
}
