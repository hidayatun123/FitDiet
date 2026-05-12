<?php

session_start();

include 'config/dynamodb.php';

$foodId = $_POST['food_id'];

$getFood = $dynamodb->getItem([

    'TableName' => 'foods',

    'Key' => [

        'id' => ['S' => $foodId]

    ]

]);

$food = $getFood['Item'];

$dynamodb->putItem([

    'TableName' => 'food_logs',

    'Item' => [

        'id' => [
            'S' => uniqid()
        ],

        'meal_type' => [
            'S' => $_POST['meal_type']
        ],

        'food_name' => [
            'S' => $food['food_name']['S']
        ],

        'calories' => [
            'N' => $food['calories']['N']
        ],

        'image' => [
            'S' => $food['image']['S']
        ],

        'created_at' => [
            'S' => date('Y-m-d H:i:s')
        ]

    ]

]);

header("Location: food-diary.php");
exit;