<?php

namespace App\Models;

use App\Admin\Ui\AdminTable;
use App\Models\Model;
use App\Models\Concerns\HasMetaData;
use App\Models\Concerns\Sluggable;
use App\Models\Concerns\Translatable;

class Region extends Model
{
    use Translatable, Sluggable, HasMetaData;

    
    protected $with = ['translations'];

   
    protected $translatedAttributes = ['name'];

    protected $slugAttribute = 'name';

   
   
}
