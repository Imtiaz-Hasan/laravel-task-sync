<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Provider
    |--------------------------------------------------------------------------
    | Which task provider driver to use. Implement Tasklink\Contracts\TaskProvider
    | to add your own.
    */
    'provider' => env('TASKLINK_PROVIDER', 'clickup'),

    'drivers' => [
        'clickup' => [
            'client_id' => env('TASKLINK_CLICKUP_CLIENT_ID'),
            'client_secret' => env('TASKLINK_CLICKUP_CLIENT_SECRET'),
            'redirect' => env('TASKLINK_CLICKUP_REDIRECT'),
            'api_base' => env('TASKLINK_CLICKUP_API_BASE', 'https://api.clickup.com/api/v2'),
            'authorize_base' => env('TASKLINK_CLICKUP_AUTHORIZE_BASE', 'https://app.clickup.com/api'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | OAuth callback route
    |--------------------------------------------------------------------------
    | Inbound redirect endpoint that exchanges the code for a token. Off by default.
    */
    'callback' => [
        'enabled' => (bool) env('TASKLINK_CALLBACK_ENABLED', false),
        'prefix' => env('TASKLINK_CALLBACK_PREFIX', 'tasklink'),
        'middleware' => ['web'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue
    |--------------------------------------------------------------------------
    */
    'queue' => [
        'connection' => env('TASKLINK_QUEUE_CONNECTION'),
        'queue' => env('TASKLINK_QUEUE', 'default'),
    ],

];
