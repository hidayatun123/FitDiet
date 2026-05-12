<?php

session_start();

include '../config/dynamodb.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if(empty($email) || empty($password)){

    die("Email dan password wajib diisi");
}

$result = $dynamodb->scan([
    'TableName' => 'users'
]);

$users = $result['Items'];

foreach($users as $user){

    $dbEmail = $user['email']['S'] ?? '';
    $dbPassword = $user['password']['S'] ?? '';

    if(

        $dbEmail == $email &&

        password_verify(
            $password,
            $dbPassword
        )
    ){

     $_SESSION['user'] = [

    'id' => $user['id']['S'],

    'name' => $user['full_name']['S'],

    'photo' => $user['photo']['S'] ?? '',

    'height' => $user['height']['N'] ?? 0,

    'weight' => $user['weight']['N'] ?? 0,

    'age' => $user['age']['N'] ?? 0
];
        header("Location: ../dashboard.php");
        exit;
    }
}

echo "Login failed";