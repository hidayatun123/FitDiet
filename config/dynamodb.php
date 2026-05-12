<?php

require __DIR__ . '/../vendor/autoload.php';

use Aws\DynamoDb\DynamoDbClient;

$dynamodb = new DynamoDbClient([

    'version' => 'latest',

    'region' => 'us-east-1',

    'endpoint' => 'http://host.docker.internal:4566',

    'credentials' => [

        'key' => 'test',

        'secret' => 'test'
    ]
]);