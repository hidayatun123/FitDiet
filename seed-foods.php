<?php

session_start();

include 'config/dynamodb.php';

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
}

if(isset($_POST['update_weight'])){

    $weight = $_POST['weight'];

    $_SESSION['user']['weight'] = $weight;

    header("Location: profile.php");
    exit;
}

$user = $_SESSION['user'];

include 'includes/header.php';

?>

<div class="container py-3 mt-2">

<div class="d-flex justify-content-between align-items-center mb-5">

<h4 class="fw-bold mb-0">
My Profile 👤
</h4>

<div class="d-flex gap-2">

<a href="dashboard.php"
class="btn btn-success btn-sm rounded-pill px-4">

Back

</a>

<a href="auth/logout.php"
class="btn btn-danger btn-sm rounded-pill px-4">

Logout

</a>

</div>

</div>

<div class="text-center mb-4">

<img

src="uploads/<?= $user['photo'] ?? 'default.png'; ?>"

width="120"

class="rounded-circle shadow"

style="
height:120px;
width:120px;
object-fit:cover;
">

<h3 class="fw-bold mt-3">

<?= $user['name'] ?? 'Guest User'; ?>

</h3>

<p class="text-muted">

User Profile

</p>

</div>

<div class="card card-custom p-4 mb-3">

<div class="card card-custom p-4 mb-3">

<h5 class="fw-bold mb-3">

Update Weight ⚖️

</h5>

<form method="POST">

<input
type="number"
name="weight"
class="form-control mb-3"

placeholder="Enter new weight"
required>

<button
type="submit"
name="update_weight"
class="btn btn-success w-100 rounded-4">

Save Weight

</button>

</form>

</div>

<h5 class="fw-bold mb-3">

Body Information

</h5>

<div class="row">

<div class="col-4 text-center">

<h3 class="fw-bold text-success">

<?= $user['weight'] ?? '0'; ?>

</h3>

<p class="text-muted">
Kg
</p>

</div>

<div class="col-4 text-center">

<h3 class="fw-bold text-success">

<?= $user['height'] ?? '0'; ?>

</h3>

<p class="text-muted">
Cm
</p>

</div>

<div class="col-4 text-center">

<h3 class="fw-bold text-success">

<?= $user['age'] ?? '0'; ?>

</h3>

<p class="text-muted">
Age
</p>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>