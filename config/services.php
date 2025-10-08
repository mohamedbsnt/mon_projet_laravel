<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // Configuration pour l'API source Devaito
    'devaito_api' => [
        'base_url' => env('DEVAITO_API_BASE_URL', 'https://medhant.devaito.com'),
        'products_endpoint' => env('DEVAITO_PRODUCTS_ENDPOINT', '/api/fetch-all-products'),
        'api_key' => env('DEVAITO_API_KEY'),
        'timeout' => env('DEVAITO_API_TIMEOUT', 30),
    ],

    // Configuration Google Merchant Center
    'google_merchant' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'merchant_id' => env('GOOGLE_MERCHANT_ID'),
        'access_token' => env('GOOGLE_ACCESS_TOKEN'),
        'refresh_token' => env('GOOGLE_REFRESH_TOKEN'),
        'base_url' => env('GOOGLE_MERCHANT_BASE_URL', 'https://shoppingcontent.googleapis.com/content/v2.1/'),
        'scopes' => [
            'https://www.googleapis.com/auth/content',
        ],
        'redirect_uri' => env('GOOGLE_REDIRECT_URI', env('APP_URL').'/auth/google/callback'),
    ],

    // Configuration Facebook Business
    'facebook_business' => [
        'app_id' => env('FACEBOOK_APP_ID'),
        'app_secret' => env('FACEBOOK_APP_SECRET'),
        'access_token' => env('FACEBOOK_ACCESS_TOKEN'),
        'business_id' => env('FACEBOOK_BUSINESS_ID'),
        'catalog_id' => env('FACEBOOK_CATALOG_ID'),
        'base_url' => 'https://graph.facebook.com/v18.0/',
    ],

    // Configuration Amazon Marketplace
    'amazon_marketplace' => [
        'client_id' => env('AMAZON_CLIENT_ID'),
        'client_secret' => env('AMAZON_CLIENT_SECRET'),
        'refresh_token' => env('AMAZON_REFRESH_TOKEN'),
        'marketplace_id' => env('AMAZON_MARKETPLACE_ID'),
        'seller_id' => env('AMAZON_SELLER_ID'),
        'base_url' => env('AMAZON_SP_API_BASE_URL', 'https://sellingpartnerapi-eu.amazon.com'),
        'region' => env('AMAZON_REGION', 'eu-west-1'),
    ],

    // Configuration eBay
    'ebay' => [
        'client_id' => env('EBAY_CLIENT_ID'),
        'client_secret' => env('EBAY_CLIENT_SECRET'),
        'access_token' => env('EBAY_ACCESS_TOKEN'),
        'refresh_token' => env('EBAY_REFRESH_TOKEN'),
        'environment' => env('EBAY_ENVIRONMENT', 'sandbox'), // sandbox ou production
        'base_url' => env('EBAY_ENVIRONMENT', 'sandbox') === 'sandbox' 
            ? 'https://api.sandbox.ebay.com'
            : 'https://api.ebay.com',
    ],

];
