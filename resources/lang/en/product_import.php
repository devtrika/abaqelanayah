<?php

return [
    'title' => 'Bulk create / update products from Excel',
    'hint' => 'Products whose reference number exists are updated; the rest are added as new products.',
    'file' => 'products file',
    'drop' => 'Drop the file here or click to choose',
    'types' => 'xlsx, xls or csv — up to 20 MB',
    'submit' => 'Upload products',
    'uploading' => 'Uploading products... keep this page open',
    'template' => 'Download template',
    'guide' => 'Column order',
    'confirm' => 'Products will be added and updated from this file. Continue?',
    'columns' => ['Reference', 'Barcode', 'Name', 'Price', 'Special price', 'Quantity', 'Main category', 'Sub category', 'Brand'],
    'notes' => [
        'The first row is a header and is skipped.',
        'The reference number is used to match existing products.',
        'Leave a cell empty to keep its current value (except quantity).',
        'Write All as the main category to add the product to every category.',
        'Missing categories and brands are created automatically.',
    ],
    'result_title' => 'Upload result',
    'created' => 'new products',
    'updated' => 'updated products',
    'skipped' => 'empty rows',
    'failed' => 'failed rows',
    'row_failed' => 'Row :row (:ref) was not saved.',
];
