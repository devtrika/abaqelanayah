<?php

namespace App\Models;

use App\Models\TranslationModel;

class AttributeValueTranslation extends TranslationModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['value'];
}
