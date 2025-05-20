<?php

namespace Modules\Page\Entities;

use Modules\Admin\Ui\AdminTable;
use Modules\Support\Eloquent\Model;
use Modules\Meta\Eloquent\HasMetaData;
use Modules\Support\Eloquent\Sluggable;
use Modules\Support\Eloquent\Translatable;

class Region extends Model
{
    use Translatable, Sluggable, HasMetaData;

    
    protected $with = ['translations'];

   
    protected $translatedAttributes = ['name'];

    protected $slugAttribute = 'name';

   
   
}
