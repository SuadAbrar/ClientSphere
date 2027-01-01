<?php

return [

    'logo' => [

        /*
        |--------------------------------------------------------------------------
        | Company Logo Disk
        |--------------------------------------------------------------------------
        |
        | The filesystem disk used to store company logos. The public disk is
        | recommended for logos displayed in the application and documents.
        |
        */

        'disk' => env('COMPANY_LOGO_DISK', 'public'),

        /*
        |--------------------------------------------------------------------------
        | Company Logo Directory
        |--------------------------------------------------------------------------
        |
        | Relative directory on the configured disk where logo files are stored.
        |
        */

        'directory' => 'company/logos',

        /*
        |--------------------------------------------------------------------------
        | Maximum Logo Size
        |--------------------------------------------------------------------------
        |
        | Maximum upload size in kilobytes.
        |
        */

        'max_size_kb' => 2048,

        /*
        |--------------------------------------------------------------------------
        | Allowed Logo MIME Types
        |--------------------------------------------------------------------------
        |
        | Only these safe image formats are accepted for company logos.
        |
        */

        'allowed_mimes' => [
            'image/jpeg',
            'image/png',
            'image/webp',
        ],

    ],

];
