<?php

session_start();

include 'config/dynamodb.php';

$weight =
$_POST['weight'];

$dynamodb->putItem([

    'TableName' => 'weight_logs',

    'Item' => [

        'id' => [
            'S' => uniqid()
        ],

        'user_email' => [
            'S' => $_SESSION['user']['email']
        ],

        'weight' => [
            'N' => (string)$weight
        ],

        'created_at' => [
            'S' => date('Y-m-d H:i:s')
        ]
    ]
]);

$_SESSION['user']['weight']
= $weight;

header(
"Location: weight-tracker.php"
);