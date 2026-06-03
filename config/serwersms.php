<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SerwerSMS API Credentials
    |--------------------------------------------------------------------------
    |
    | Your SerwerSMS API username and password. It is strongly recommended
    | to create a dedicated API user in the Client Panel under:
    | Settings → Interface Settings → HTTP API → API Users
    |
    */

    'username' => env('SERWERSMS_USERNAME', ''),

    'password' => env('SERWERSMS_PASSWORD', ''),

    /*
    |--------------------------------------------------------------------------
    | API Base URL
    |--------------------------------------------------------------------------
    */

    'api_url' => env('SERWERSMS_API_URL', 'https://api2.serwersms.pl/'),

    /*
    |--------------------------------------------------------------------------
    | Response Format
    |--------------------------------------------------------------------------
    | Supported: "json" or "xml"
    */

    'format' => env('SERWERSMS_FORMAT', 'json'),

    /*
    |--------------------------------------------------------------------------
    | SSL Verification
    |--------------------------------------------------------------------------
    | Enable or disable SSL certificate verification.
    | Should always be true in production.
    */

    'ssl_verify' => env('SERWERSMS_SSL_VERIFY', true),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    | Maximum number of seconds to wait for an API response.
    */

    'timeout' => env('SERWERSMS_TIMEOUT', 30),

];
