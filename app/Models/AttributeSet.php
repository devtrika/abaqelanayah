<?php

namespace App\Models;

use App\Admin\Ui\AdminTable;
use App\Models\Model;
use App\Models\Concerns\Translatable;

class AttributeSet extends Model
{
    use Translatable;

    /**
     * The relations to eager load on every query.
     *
     * @var array
     */
    protected $with = ['translations'];

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that are translatable.
     *
     * @var array
     */
    public $translatedAttributes = ['name'];

    public function attributes()
    {
        return $this->hasMany(Attribute::class);
    }

    public function table()
    {
        return new AdminTable($this->newQuery());
    }
}
