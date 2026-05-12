<?php

session_start();

include 'config/dynamodb.php';

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
}

/* =========================
   GET WEIGHT DATA
========================= */

$result =
$dynamodb->scan([

    'TableName' => 'weight_logs'
]);

$getWeights =
$result['Items'];

$current =
count($getWeights) > 0
? end($getWeights)
: null;

include 'includes/header.php';

?>

<div class="container py-4">

<div class="d-flex
justify-content-between
align-items-center mb-4">

<div>

<h4 class="fw-bold">

Weight Tracker 📈

</h4>

<p class="text-muted">

Track your body progress

</p>

</div>

<a href="dashboard.php"
class="btn btn-success
rounded-pill
px-4">

Back

</a>

</div>

<!-- Current Weight -->

<div class="card card-custom p-4 mb-4 text-center">

<h6 class="text-muted">

Current Weight

</h6>

<h1 class="fw-bold display-4">

<?= $current
? $current['weight']['N']
: '0'; ?> kg

</h1>

</div>

<!-- Add Weight -->

<div class="card card-custom p-4 mb-4">

<form action="save-weight.php"
method="POST">

<div class="mb-3">

<label class="fw-semibold">

Add Weight (kg)

</label>

<input
type="number"
step="0.1"
name="weight"
class="form-control
rounded-4 p-3"
required>

</div>

<button class="btn btn-green w-100">

Save Weight

</button>

</form>

</div>

<!-- History -->

<div class="card card-custom p-4">

<h5 class="fw-bold mb-4">

Weight History

</h5>

<?php foreach($getWeights as $row) : ?>

<div class="d-flex
justify-content-between
align-items-center
border-bottom py-3">

<div>

<h6 class="fw-bold mb-1">

<?= $row['weight']['N']; ?> kg

</h6>

<p class="text-muted small mb-0">

<?= $row['created_at']['S']; ?>

</p>

</div>

<div class="text-success fw-bold">

✔

</div>

</div>

<?php endforeach; ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>