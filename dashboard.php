<?php

session_start();
include 'config/dynamodb.php';


if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
}

$user = $_SESSION['user'];

$bmi = 0;

if($user['height'] > 0){

    $height_meter =
    $user['height'] / 100;

    $bmi =
    $user['weight'] /
    ($height_meter * $height_meter);
}

$idealMin =
($user['height'] - 100) - 10;

$idealMax =
($user['height'] - 100);

$status =
"Normal ✅";

$statusColor =
"text-success";

if($bmi < 18.5){

    $status =
    "Underweight ⚠";

    $statusColor =
    "text-warning";
}

if($bmi >= 25){

    $status =
    "Overweight ⚠";

    $statusColor =
    "text-danger";
}

/* =========================
   WATER TRACKER
========================= */

$waterResult =
$dynamodb->scan([

    'TableName' => 'water_logs'
]);

$totalWater =
count($waterResult['Items']);


/* =========================
   CCALOARIES
========================= */

$foodResult =
$dynamodb->scan([

    'TableName' => 'food_logs'
]);

$foods =
$foodResult['Items'];

$totalCalories = 0;

foreach($foods as $food){

    $totalCalories +=
    (int)$food['calories']['N'];
}

/* =========================
   TOTAL MEALS
========================= */

$foodResult =
$dynamodb->scan([

    'TableName' => 'food_logs'
]);

$foods =
$foodResult['Items'];

$totalMeals =
count($foods);

$totalCalories = 0;

foreach($foods as $food){

    $totalCalories +=
    (int)$food['calories']['N'];
}

include 'includes/header.php';

?>
<div class="container py-4">

<!-- TOP HEADER -->

<div class="d-flex
justify-content-between
align-items-center
mb-4">

<div>


<p class="text-muted mb-0">
Stay healthy today
</p>

</div>

<div class="d-flex gap-2">

<a href="progress.php"
class="btn btn-light rounded-4">

<i class="bi bi-graph-up"></i>

</a>

<a href="profile.php"
class="btn btn-light rounded-4">

<i class="bi bi-person"></i>

</a>

<a href="auth/logout.php"
class="btn btn-danger rounded-4">

Logout

</a>

</div>

</div>

<!-- HERO BANNER -->

<div class="card
card-custom
overflow-hidden
mb-4">

<img
src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=1200"
style="height:200px;
object-fit:cover;"
class="w-100">

<div class="p-3">

<h5 class="fw-bold">
Healthy Eating Starts Today
</h5>

<p class="text-muted">
Track your calories &
progress daily
</p>

</div>

</div>

<div class="card
card-custom
p-4
mb-4">

<h5 class="fw-bold mb-3">

Ideal Body Check 📏

</h5>

<div class="row">

<div class="col-6">

<p class="text-muted mb-1">

Height

</p>

<h4 class="fw-bold">

<?= $user['height']; ?> cm

</h4>

</div>

<div class="col-6">

<p class="text-muted mb-1">

Ideal Weight

</p>

<h4 class="fw-bold">

<?= $idealMin; ?> -
<?= $idealMax; ?> kg

</h4>

</div>

</div>

<hr>

<h5 class="
<?= $statusColor; ?>
fw-bold">

<?= $status; ?>

</h5>

</div>

<!-- STATS -->

<div class="row">

<!-- BMI -->

<div class="col-6 mb-3">

<div class="card
card-custom
p-3">

<i class="bi bi-heart-pulse-fill
text-success fs-2"></i>

<p class="text-muted mt-2 mb-1">
BMI
</p>

<h4 class="fw-bold">
<?= number_format($bmi,1); ?>
</h4>

</div>

</div>

<!-- CALORIES -->

<div class="col-6 mb-3">

<div class="card
card-custom
p-3">

<i class="bi bi-fire
text-danger fs-2"></i>

<p class="text-muted mt-2 mb-1">
Calories
</p>

<h4 class="fw-bold">
<?= $totalCalories; ?> kcal
</h4>

</div>

</div>

<!-- WATER -->

<div class="col-6 mb-3">

<a href="water-tracker.php"
class="text-decoration-none
text-dark">

<div class="card
card-custom
p-3">

<i class="bi bi-droplet-fill
text-primary fs-2"></i>

<p class="text-muted mt-2 mb-1">
Water
</p>

<h4 class="fw-bold">
<?= $totalWater; ?>/8 Glass
</h4>

</div>

</a>

</div>

<!-- WEIGHT -->

<div class="col-6 mb-3">

<div class="card
card-custom
p-3">

<i class="bi bi-speedometer2
text-warning fs-2"></i>

<p class="text-muted mt-2 mb-1">
Weight
</p>

<h4 class="fw-bold">
<?= $user['weight']; ?> kg
</h4>

</div>

</div>

</div>

<!-- DAILY GOAL -->

<div class="card
card-custom
p-4
mb-4">

<?php

$goal = 2000;

$percent =
($totalCalories / $goal) * 100;

$barColor = "bg-success";

$statusText =
"Good progress today ✅";

$statusClass =
"alert-success";

if($totalCalories >= 1500){

    $barColor = "bg-warning";

    $statusText =
    "Almost reaching limit ⚠";

    $statusClass =
    "alert-warning";
}

if($totalCalories >= 2000){

    $barColor = "bg-danger";

    $statusText =
    "Too many calories today ⚠";

    $statusClass =
    "alert-danger";
}

?>

<div class="progress
rounded-pill"
style="height:14px;">

<div class="progress-bar
<?= $barColor; ?>"

role="progressbar"

style="
width:
<?= min($percent,100); ?>%;
">

</div>

</div>

<div class="alert
<?= $statusClass; ?>
rounded-4 mt-3">

<?= $statusText; ?>

</div>

<p class="fw-semibold
text-muted
mt-3
mb-0
fs-5">
Keep tracking your meals 🔥
</p>

</div>


<!-- DAILY ACTIVITY -->

<div class="card
card-custom
p-4
mb-4">

<h5 class="fw-bold mb-3">

Today's Activity

</h5>

<div class="row text-center">

<div class="col-4">

<h4 class="fw-bold text-success">

<?= $totalMeals; ?>

</h4>

<p class="small text-muted">

Meals

</p>

</div>

<div class="col-4">

<h4 class="fw-bold text-primary">

<?= $totalWater; ?>

</h4>

<p class="small text-muted">

Water

</p>

</div>

<div class="col-4">

<h4 class="fw-bold text-danger">

<?= $totalCalories; ?>

</h4>

<p class="small text-muted">

Calories

</p>

</div>

</div>

</div>

<!-- RECOMMENDED MEALS -->

<h5 class="fw-bold
mt-4
mb-3">

Recommended Meals

</h5>

<!-- CARD 1 -->

<div class="card
card-custom
mb-3
overflow-hidden">

<img
src="https://images.unsplash.com/photo-1547592180-85f173990554?w=1200"
style="height:180px;
object-fit:cover;"
class="w-100">

<div class="p-3">

<h5 class="fw-bold">
Chicken Salad Bowl
</h5>

<p class="text-muted">
320 kcal • High Protein
</p>

</div>

</div>

<!-- CARD 2 -->

<div class="card
card-custom
mb-5
overflow-hidden">

<img
src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=1200"
style="height:180px;
object-fit:cover;"
class="w-100">

<div class="p-3">

<h5 class="fw-bold">
Healthy Green Salad
</h5>

<p class="text-muted">
250 kcal • Low Fat
</p>

</div>

</div>

</div>


<!-- MOTIVATION CARD -->

<div class="card
border-0
shadow-sm
mb-5
overflow-hidden"

style="
background:
linear-gradient(
135deg,
#22c55e,
#16a34a
);
border-radius:25px;
">

<div class="p-4 text-white">

<div class="d-flex
justify-content-between
align-items-center">

<div>

<h4 class="fw-bold">

Stay Healthy 💚

</h4>

<p class="mb-0"
style="opacity:0.9;">

Healthy habits
start with consistency.

</p>

</div>

<div style="
font-size:60px;
opacity:0.3;
">

<i class="bi bi-heart-pulse-fill"></i>

</div>

</div>

<!-- BUTTON -->

<a href="food-diary.php"
class="btn btn-light
rounded-4
mt-4
fw-semibold">

Track Meal

</a>

</div>

</div>

<!-- BOTTOM NAVIGATION -->

<div class="fixed-bottom
bg-white
shadow-lg">

<div class="d-flex
justify-content-around
py-3">

<!-- HOME -->

<a href="dashboard.php"
class="text-success
text-center
text-decoration-none">

<i class="bi bi-house-fill fs-4"></i>

<br>

Home

</a>

<!-- MEALS -->

<a href="food-diary.php"
class="text-dark
text-center
text-decoration-none">

<i class="bi bi-egg-fried fs-4"></i>

<br>

Meals

</a>

<!-- PROGRESS -->

<a href="progress.php"
class="text-dark
text-center
text-decoration-none">

<i class="bi bi-graph-up fs-4"></i>

<br>

Progress

</a>

<!-- PROFILE -->

<a href="profile.php"
class="text-dark
text-center
text-decoration-none">

<i class="bi bi-person fs-4"></i>

<br>

Profile

</a>

</div>

</div>

<?php include 'includes/footer.php'; ?>