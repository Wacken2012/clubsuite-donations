<?php
return [
    'routes' => [
        ['name' => 'page#index', 'url' => '/', 'verb' => 'GET'],
        ['name' => 'donation#index', 'url' => '/donations', 'verb' => 'GET'],
        ['name' => 'donation#create', 'url' => '/donations', 'verb' => 'POST'],
        ['name' => 'donation#show', 'url' => '/donations/{id}', 'verb' => 'GET'],
        ['name' => 'receipt#index', 'url' => '/receipts', 'verb' => 'GET'],
        ['name' => 'receipt#create', 'url' => '/receipts', 'verb' => 'POST'],
        ['name' => 'receipt#show', 'url' => '/receipts/{id}', 'verb' => 'GET'],
    ],
];
