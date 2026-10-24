<?php

namespace App\Models;

use App\Models\TranslationModel;

class TaxClassTranslation extends TranslationModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['label'];
}
