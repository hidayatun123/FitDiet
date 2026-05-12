<?php

session_start();

include 'config/dynamodb.php';

$dynamodb->putItem([

    'TableName' => 'water_logs',

    'Item' => [

        'id' => [
            'S' => uniqid()
        ],

        'user_email' => [
            'S' => $_SESSION['user']['email']
        ],

        'glasses' => [
            'N' => "1"
        ],

        'created_at' => [
            'S' => date('Y-m-d H:i:s')
        ]
    ]
]);

header(
"Location: water-tracker.php"
);