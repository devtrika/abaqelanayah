<?php

namespace App\Models;

use App\Models\TranslationModel;

class SliderSlideTranslation extends TranslationModel
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'file_id',
        'caption_1',
        'caption_2',
        'direction',
        'call_to_action_text',
    ];
}
