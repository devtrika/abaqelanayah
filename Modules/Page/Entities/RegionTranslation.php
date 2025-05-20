<?php

namespace Modules\Page\Entities;

use Modules\Support\Eloquent\TranslationModel;

class RegionTranslation extends TranslationModel
{
    protected $fillable = ['name'];
}
