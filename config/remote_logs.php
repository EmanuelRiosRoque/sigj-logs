<?php

return [

    'servers' => [

        'front_civil' => [
            'nombre' => env('REMOTE_LOG_FRONT_CIVIL_NAME', 'Front Civil'),
            'host' => env('REMOTE_LOG_FRONT_CIVIL_HOST'),
            'port' => (int) env('REMOTE_LOG_FRONT_CIVIL_PORT', 22),
            'user' => env('REMOTE_LOG_FRONT_CIVIL_USER'),
            'password' => env('REMOTE_LOG_FRONT_CIVIL_PASSWORD'),
            'base_path' => env('REMOTE_LOG_FRONT_CIVIL_BASE_PATH'),

            'logs' => [
                'laravel' => [
                    'nombre' => 'Laravel actual',
                    'type' => 'fixed',
                    'path' => env('REMOTE_LOG_FRONT_CIVIL_LARAVEL_LOG'),
                ],
            ],
        ],

        'back_civil' => [
            'nombre' => env('REMOTE_LOG_BACK_CIVIL_NAME', 'Back Civil'),
            'host' => env('REMOTE_LOG_BACK_CIVIL_HOST'),
            'port' => (int) env('REMOTE_LOG_BACK_CIVIL_PORT', 22),
            'user' => env('REMOTE_LOG_BACK_CIVIL_USER'),
            'password' => env('REMOTE_LOG_BACK_CIVIL_PASSWORD'),
            'base_path' => env('REMOTE_LOG_BACK_CIVIL_BASE_PATH'),

            'logs' => [
                'laravel_daily' => [
                    'nombre' => 'Laravel por fecha',
                    'type' => 'daily',
                    'pattern' => '/sigj_back/html/sicor_extendido/storage/logs/laravel-{date}.log',
                ],
            ],
        ],

        'front_familiar' => [
            'nombre' => env('REMOTE_LOG_FRONT_FAMILIAR_NAME', 'Front Familiar'),
            'host' => env('REMOTE_LOG_FRONT_FAMILIAR_HOST'),
            'port' => (int) env('REMOTE_LOG_FRONT_FAMILIAR_PORT', 22),
            'user' => env('REMOTE_LOG_FRONT_FAMILIAR_USER'),
            'password' => env('REMOTE_LOG_FRONT_FAMILIAR_PASSWORD'),
            'base_path' => env('REMOTE_LOG_FRONT_FAMILIAR_BASE_PATH'),

            'logs' => [
                'laravel' => [
                    'nombre' => 'Laravel actual',
                    'type' => 'fixed',
                    'path' => env('REMOTE_LOG_FRONT_FAMILIAR_LARAVEL_LOG'),
                ],

                // Úsalo solo si este servidor también maneja logs por fecha:
                'laravel_daily' => [
                    'nombre' => 'Laravel por fecha',
                    'type' => 'daily',
                    'pattern' => '/san/www/html/sicor_extendido_80/storage/logs/laravel-{date}.log',
                ],
            ],
        ],

        'back_familiar' => [
            'nombre' => env('REMOTE_LOG_BACK_FAMILIAR_NAME', 'Back Familiar'),
            'host' => env('REMOTE_LOG_BACK_FAMILIAR_HOST'),
            'port' => (int) env('REMOTE_LOG_BACK_FAMILIAR_PORT', 22),
            'user' => env('REMOTE_LOG_BACK_FAMILIAR_USER'),
            'password' => env('REMOTE_LOG_BACK_FAMILIAR_PASSWORD'),
            'base_path' => env('REMOTE_LOG_BACK_FAMILIAR_BASE_PATH'),

            'logs' => [
                'laravel' => [
                    'nombre' => 'Laravel actual',
                    'type' => 'fixed',
                    'path' => env('REMOTE_LOG_BACK_FAMILIAR_LARAVEL_LOG'),
                ],
            ],
        ],

        'front_laboral' => [
            'nombre' => env('REMOTE_LOG_FRONT_LABORAL_NAME', 'Front Laboral'),
            'host' => env('REMOTE_LOG_FRONT_LABORAL_HOST'),
            'port' => (int) env('REMOTE_LOG_FRONT_LABORAL_PORT', 22),
            'user' => env('REMOTE_LOG_FRONT_LABORAL_USER'),
            'password' => env('REMOTE_LOG_FRONT_LABORAL_PASSWORD'),
            'base_path' => env('REMOTE_LOG_FRONT_LABORAL_BASE_PATH'),

            'logs' => [
                'laravel' => [
                    'nombre' => 'Laravel actual',
                    'type' => 'fixed',
                    'path' => env('REMOTE_LOG_FRONT_LABORAL_LARAVEL_LOG'),
                ],
            ],
        ],

        'back_laboral' => [
            'nombre' => env('REMOTE_LOG_BACK_LABORAL_NAME', 'Back Laboral'),
            'host' => env('REMOTE_LOG_BACK_LABORAL_HOST'),
            'port' => (int) env('REMOTE_LOG_BACK_LABORAL_PORT', 22),
            'user' => env('REMOTE_LOG_BACK_LABORAL_USER'),
            'password' => env('REMOTE_LOG_BACK_LABORAL_PASSWORD'),
            'base_path' => env('REMOTE_LOG_BACK_LABORAL_BASE_PATH'),

            'logs' => [
                'laravel' => [
                    'nombre' => 'Laravel actual',
                    'type' => 'fixed',
                    'path' => env('REMOTE_LOG_BACK_LABORAL_LARAVEL_LOG'),
                ],
            ],
        ],

        'front_adm' => [
            'nombre' => env('REMOTE_LOG_FRONT_ADM_NAME', 'Front Adm'),
            'host' => env('REMOTE_LOG_FRONT_ADM_HOST'),
            'port' => (int) env('REMOTE_LOG_FRONT_ADM_PORT', 22),
            'user' => env('REMOTE_LOG_FRONT_ADM_USER'),
            'password' => env('REMOTE_LOG_FRONT_ADM_PASSWORD'),
            'base_path' => env('REMOTE_LOG_FRONT_ADM_BASE_PATH'),

            'logs' => [
                'laravel' => [
                    'nombre' => 'Laravel actual',
                    'type' => 'fixed',
                    'path' => env('REMOTE_LOG_FRONT_ADM_LARAVEL_LOG'),
                ],
            ],
        ],

        'cat_prod' => [
            'nombre' => env('REMOTE_LOG_CAT_PROD_NAME', 'Cat Prod'),
            'host' => env('REMOTE_LOG_CAT_PROD_HOST'),
            'port' => (int) env('REMOTE_LOG_CAT_PROD_PORT', 22),
            'user' => env('REMOTE_LOG_CAT_PROD_USER'),
            'password' => env('REMOTE_LOG_CAT_PROD_PASSWORD'),
            'base_path' => env('REMOTE_LOG_CAT_PROD_BASE_PATH'),

            'logs' => [
                'laravel' => [
                    'nombre' => 'Laravel actual',
                    'type' => 'fixed',
                    'path' => env('REMOTE_LOG_CAT_PROD_LARAVEL_LOG'),
                ],
            ],
        ],

    ],

];