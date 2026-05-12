<?php

session_start();

include 'config/dynamodb.php';

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
}

/* =========================
   GET FOOD DATA
========================= */

$result =
$dynamodb->scan([

    'TableName' => 'food_logs'
]);

$foods =
$result['Items'];

$todayCalories = 0;

foreach($foods as $food){

    $todayCalories +=
    (int)$food['calories']['N'];
}

$goal = 2000;

$progress =
($todayCalories / $goal) * 100;

include 'includes/header.php';

?>

<div class="container py-4">

<div class="d-flex
justify-content-end
mb-3">

<a href="dashboard.php"
class="btn btn-success
btn-sm rounded-pill px-3 shadow-sm">

← Back

</a>

</div>

<h3 class="fw-bold mb -0">

Progress Today 📈

</h3>

<div class="card card-custom p-4 mb-4 text-center">

<h1 class="fw-bold text-success">

<?= $todayCalories; ?>

</h1>

<p class="text-muted">

Calories Today

</p>

<?php

$barColor = "bg-success";

if($todayCalories >= 1500){
    $barColor = "bg-warning";
}

if($todayCalories >= 2000){
    $barColor = "bg-danger";
}

?>

<div class="progress mb-3"
style="
height:20px;
border-radius:20px;
">

<div
class="progress-bar
<?= $barColor; ?>"

style="
width:
<?= min($progress,100); ?>%
">

</div>

</div>

<p>

Goal:
<?= $goal; ?> kcal

</p>

</div>

<div class="card card-custom p-4">

<h5 class="fw-bold mb-3">

Health Status

</h5>

<?php if($todayCalories < 1500) : ?>

<div class="alert alert-warning rounded-4">

You need more nutrition today 🍎

</div>

<?php elseif($todayCalories <= 2200) : ?>

<div class="alert alert-success rounded-4">

Great! Your calories are balanced ✅

</div>

<?php else : ?>

<div class="alert alert-danger rounded-4">

Too many calories today ⚠️

</div>

<?php endif; ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>