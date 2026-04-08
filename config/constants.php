<?php

return [

    /*
    |--------------------------------------------------------------------------
    | User Defined Variables
    |--------------------------------------------------------------------------
    |
    | This is a set of variables that are made specific to this application
    | that are better placed here rather than in .env file.
    | Use config('your_key') to get the values.
    |
    */

    'upload_max_filesize' =>env('upload_max_filesize', ini_get('upload_max_filesize')),

    //  'upload_max_filesize' => env('upload_max_filesize', '10MB'),
      'invoice_length'      => env('invoice_length', '8'),
      'po_no_length'        => env('po_no_length', '9'),

];