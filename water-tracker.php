<?php

session_start();

include 'config/dynamodb.php';

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
}

/* =========================
   GET WATER HISTORY
========================= */

$result =
$dynamodb->scan([

    'TableName' => 'water_logs'
]);

$history =
$result['Items'];

$totalWater =
count($history);

include 'includes/header.php';

?>

<div class="container py-4">

<!-- HEADER -->

<div class="d-flex
justify-content-between
align-items-center
mb-4">

<div>

<h4 class="fw-bold">

Water Tracker 💧

</h4>

<p class="text-muted mb-0">

Stay hydrated everyday

</p>

</div>

<a href="dashboard.php"
class="btn btn-primary rounded-4">

Back

</a>

</div>

<!-- WATER CARD -->

<div class="card
border-0
shadow-sm
mb-4
overflow-hidden"

style="
background:
linear-gradient(
135deg,
#3b82f6,
#2563eb
);
border-radius:25px;
">

<div class="p-4 text-white text-center">

<i class="bi bi-droplet-fill"
style="font-size:70px;"></i>

<h1 class="fw-bold mt-3">

<?= $totalWater; ?>/8

</h1>

<p>

Glasses Today

</p>

<div class="progress
bg-white
bg-opacity-25"

style="
height:12px;
border-radius:20px;
">

<div class="progress-bar
bg-white"

style="
width:
<?= min(
($totalWater / 8) * 100,
100
); ?>%;
">

</div>

</div>

</div>

</div>

<!-- ADD WATER -->

<div class="card
card-custom
p-4
mb-4">

<form action="save-water.php"
method="POST">

<button
class="btn btn-primary
w-100
rounded-4
p-3
fw-bold">

+ Add 1 Glass

</button>

</form>

</div>

<!-- HISTORY -->

<div class="card
card-custom
p-4">

<h5 class="fw-bold mb-4">

History

</h5>

<?php foreach($history as $row) : ?>

<div class="d-flex
justify-content-between
align-items-center
border-bottom
py-3">

<div>

<h6 class="fw-bold mb-1">

1 Glass Added

</h6>

<p class="text-muted small mb-0">

<?= $row['created_at']['S']; ?>

</p>

</div>

<div class="text-primary">

<i class="bi bi-droplet-fill"></i>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>