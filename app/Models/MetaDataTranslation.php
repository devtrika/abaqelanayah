<?php

namespace App\Models;

use App\Models\TranslationModel;

class MetaDataTranslation extends TranslationModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['meta_title', 'meta_description'];
}
