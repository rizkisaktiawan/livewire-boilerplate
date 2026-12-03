<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Modules
    |--------------------------------------------------------------------------
    |
    | Modules live in app/Modules/{Name}. A module can be disabled here to hide
    | its routes and navigation without deleting its code. View namespaces are
    | registered automatically by App\Providers\ModuleServiceProvider.
    |
    */

    'files' => [
        'enabled' => env('MODULE_FILES', true),
    ],

];
