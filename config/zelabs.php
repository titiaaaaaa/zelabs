<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Shopify - Configuration par défaut
    |--------------------------------------------------------------------------
    |
    | Ces valeurs sont utilisées comme fallback quand une boutique (Store)
    | n'a pas ses propres credentials Shopify configurés.
    |
    */
    'shopify' => [
        'api_version'  => env('SHOPIFY_API_VERSION', '2024-01'),
        'access_token' => env('SHOPIFY_ACCESS_TOKEN'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Google Sheets - Configuration par défaut
    |--------------------------------------------------------------------------
    |
    | La clé API Google est partagée pour tous les utilisateurs.
    | Chaque boutique peut définir son propre spreadsheet_id et range,
    | mais la clé API reste globale.
    |
    */
    'google_sheets' => [
        'api_key'       => env('GOOGLE_SHEETS_API_KEY'),
        'default_range' => env('GOOGLE_SHEETS_DEFAULT_RANGE', 'A2:L1000'),
    ],

];
