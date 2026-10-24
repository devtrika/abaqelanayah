<?php

namespace App\Models;

use App\Models\TranslationModel;

class AttributeSetTranslation extends TranslationModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];
}
