<?php

namespace Modules\Page\Entities;

use Modules\Support\Eloquent\TranslationModel;

class CityTranslation extends TranslationModel
{
    protected $fillable = ['name'];
}
