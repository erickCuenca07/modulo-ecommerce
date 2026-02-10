<?php

return [
    'name' => 'Ecommerce',

    /*
    |--------------------------------------------------------------------------
    | Email Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for email templates and settings
    |
    */

    'emails' => [
        'welcome' => [
            'subject' => '¡Bienvenido a nuestra tienda!',
            'template' => 'ecommerce::emails.welcome',
            'queue' => 'mails',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for different queue types
    |
    */

    'queues' => [
        'default' => [
            'name' => 'default',
            'memory_limit' => 128,
            'timeout' => 60,
            'tries' => 3,
        ],
        'high_memory' => [
            'name' => 'high_memory',
            'memory_limit' => 512,
            'timeout' => 120,
            'tries' => 3,
        ],
        'mails' => [
            'name' => 'mails',
            'memory_limit' => 128,
            'timeout' => 60,
            'tries' => 3,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Requirements
    |--------------------------------------------------------------------------
    |
    | Configuration for password validation
    |
    */

    'password_requirements' => [
        'min_length' => 8,
        'require_lowercase' => true,
        'require_uppercase' => true,
        'require_numbers' => true,
        'require_special_chars' => true,
        'special_chars' => '@$!%*?&',
    ],
];
