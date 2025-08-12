<?php

use Greenter\Ws\Services\SunatEndpoints;

return [
    'mode' => env('GREENTER_MODE', 'beta'), // beta o prod

     'company' => [
        'ruc' => env('GREENTER_COMPANY_RUC', '20606084391'),
        'razonSocial' => env('GREENTER_COMPANY_NAME', 'VOCES SERVICIOS GENERALES DE COMUNICACIONES E.I.R.L.'),
        'nombreComercial' => env('GREENTER_COMPANY_COMMERCIAL_NAME', 'VOCES SERVICIOS GENERALES DE COMUNICACIONES E.I.R.L.'),

        'address' => [
            'ubigeo' => env('GREENTER_COMPANY_UBIGEO', '220901'),
            'departamento' => env('GREENTER_COMPANY_DEPARTMENT', 'SAN MARTIN'),
            'provincia' => env('GREENTER_COMPANY_PROVINCE', 'SAN MARTIN'),
            'distrito' => env('GREENTER_COMPANY_DISTRICT', 'TARAPOTO'),
            'direccion' => env('GREENTER_COMPANY_ADDRESS', 'JR. PEDRO DE URZUA NRO 410'),
        ],

        'certificate' => public_path('certs/certificado.pem'), //certificado cdt convertido


        'clave_sol' => [
            'user' => env('GREENTER_SOL_USER', 'UTESUNAT'),
            'password' => env('GREENTER_SOL_PASS', 'Vocessunat20'),
        ],

        'credentials' => [
            'client_id' => env('GREENTER_CLIENT_ID', '10a81ca9-a8b8-4e09-b9c5-ec1a3ec5c8bd'),
            'client_secret' => env('GREENTER_CLIENT_SECRET', 'W3kOuy6QyI3chhqg53vKQg=='),
        ],
    ],

    'endpoints' => [
        'fe' => [
            'beta' => SunatEndpoints::FE_BETA,
            'prod' => SunatEndpoints::FE_PRODUCCION,
        ],
        'retencion' => [
            'beta' => SunatEndpoints::RETENCION_BETA,
            'prod' => SunatEndpoints::RETENCION_PRODUCCION,
        ],
        'api' => [
            'beta' => [
                'auth' => 'https://gre-test.nubefact.com/v1',
                'cpe' => 'https://gre-test.nubefact.com/v1',
            ],
            'prod' => [
                'auth' => 'https://api-seguridad.sunat.gob.pe/v1',
                'cpe' => 'https://api-cpe.sunat.gob.pe/v1',
            ],
        ],
    ],

    'report' => [
        'params' => [
            'system' => [
                'logo' => env('GREENTER_COMPANY_LOGO', public_path('images/logo.jfif')),
                'hash' => '',
            ],
            'user' => [
                'header' => env('GREENTER_COMPANY_HEADER', 'Telf: <b>+51 999 340 421</b>'),
                'extras' => [
                    ['name' => 'CONDICIÓN DE PAGO', 'value' => 'Contado'],
                    ['name' => 'VENDEDOR', 'value' => 'VENDEDOR PRINCIPAL'],
                ],
                //'footer' => env('GREENTER_COMPANY_FOOTER', '<p>Nro Resolución: <b>123456789</b></p>'),

                                
                
                'footer' => env('GREENTER_COMPANY_FOOTER', '<p>RUC: 20606084391 | Dirección: VOCES SERVICIOS GENERALES DE COMUNICACIONES E.I.R.L.</p>'),

            ]
        ],
        'twigOptions' => [
            /* 'cache' => storage_path('framework/cache/data/greenter/twig'), */
            'strict_variables' => true,
        ],
        'templates' => resource_path('views/vendor/laravel-greenter'),
        'options' => [
            'no-outline',
            'viewport-size' => '1280x1024',
            'page-width' => '21cm',
            'page-height' => '29.7cm',
        ],

	//'bin_path' => env('GREENTER_PDF_BIN_PATH', '/usr/bin/wkhtmltopdf'),


    ],
];
