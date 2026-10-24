<?php

namespace App\Imports;

use App\BrandUser;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class BrandUserImport implements ToCollection
{
     public $rows;

    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection): void
    {
        $this->rows = $collection;
    }
}
