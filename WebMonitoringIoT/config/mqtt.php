<?php

return [

    'default_connection' => env('MQTT_CONNECTION', 'default'),

    'connections' => [
        'default' => [
            'host' => env('MQTT_HOST', '127.0.0.1'),
            'port' => env('MQTT_PORT', 1883),
            'username' => env('MQTT_USERNAME', null),
            'password' => env('MQTT_PASSWORD', null),
            'client_id' => env('MQTT_CLIENT_ID', 'laravel-client'),
            'keep_alive' => 60,
            'clean_session' => true,
            'protocol' => 'tcp', // 'tcp' or 'tls'
            'properties' => []
        ],
    ],

];
