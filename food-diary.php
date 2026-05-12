<?php

session_start();

include 'config/dynamodb.php';

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
}

$user = $_SESSION['user'];

/* =========================
   GET FOOD HISTORY
========================= */

$result =
$dynamodb->scan([

    'TableName' => 'food_logs'
]);

$foods =
$result['Items'];
$foods = $result['Items'];

/* =========================
   GET FOOD SEEDS
========================= */

$foodResult = $dynamodb->scan([
    'TableName' => 'foods'
]);

$foodSeeds = $foodResult['Items'];

include 'includes/header.php';

?>

<div class="container py-4">

<div class="d-flex justify-content-between mb-4">

<div>

<h4 class="fw-bold">

Food Diary 🍱

</h4>

<p class="text-muted">

Track your meals today

</p>

</div>

<a href="dashboard.php"
class="btn btn-success rounded-4">

Back

</a>

</div>

<!-- Add Meal -->

<div class="card card-custom p-4 mb-4">

<h5 class="fw-bold mb-3">

Add Meal

</h5>

<form action="save-food.php"
method="POST">

<div class="mb-3">

<label>Meal Type</label>

<select
name="meal_type"
class="form-control rounded-4 p-3">

<option>Breakfast</option>
<option>Lunch</option>
<option>Dinner</option>
<option>Snack</option>

</select>

</div>

<div class="mb-3">

<label>Select Food</label>

<select
name="food_id"
class="form-control rounded-4 p-3"
required>

<option value="">Choose Food</option>

<?php foreach($foodSeeds as $food) : ?>

<option value="<?= $food['id']['S']; ?>">

<?= $food['food_name']['S']; ?>

- <?= $food['calories']['N']; ?> kcal

</option>

<?php endforeach; ?>

</select>

</div>

<button class="btn btn-green w-100">

Save Meal

</button>

</form>

</div>

<!-- Food List -->

<h5 class="fw-bold mb-3">

Today's Meals

</h5>

<?php foreach($foods as $row) : ?>

<div class="card card-custom p-3 mb-3">

<div class="row align-items-center">

<div class="col-3">

<img
src="<?= $row['image']['S']; ?>"
class="img-fluid rounded-4"

style="
height:80px;
width:100%;
object-fit:cover;
">

</div>

<div class="col-7">

<span class="badge bg-success mb-2">

<?= $row['meal_type']['S']; ?>

</span>

<h5 class="fw-bold mb-1">

<?= $row['food_name']['S']; ?>

</h5>

<p class="text-muted mb-0">

<?= $row['calories']['N']; ?> kcal

</p>

<small class="text-secondary">

<?= $row['created_at']['S']; ?>

</small>

</div>

<div class="col-2 text-end">

<i class="bi bi-fire
text-danger fs-2"></i>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

<?php include 'includes/footer.php'; ?>