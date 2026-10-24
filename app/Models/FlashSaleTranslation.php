<?php

namespace App\Models;

use App\Models\TranslationModel;

class FlashSaleTranslation extends TranslationModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['campaign_name'];
}
