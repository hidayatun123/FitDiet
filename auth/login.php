<?php include '../includes/header.php'; ?>

<div class="container">

<div class="row justify-content-center align-items-center vh-100">

<div class="col-lg-4 col-md-6">

<div class="text-center mb-4">
<h1 class="title-green">
FitDiet
</h1>

<p class="text-muted">
Track your healthy lifestyle
</p>
</div>

<div class="card card-custom p-4">

<img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=500"
class="img-fluid rounded-4 mb-4"
style="height:200px;
object-fit:cover;">

<form action="login-process.php"
method="POST">

<div class="mb-3">
<label>Email</label>

<input
type="email"
name="email"
class="form-control rounded-4 p-3"
required>
</div>

<div class="mb-3">
<label>Password</label>

<input
type="password"
name="password"
class="form-control rounded-4 p-3"
required>
</div>

<button class="btn btn-green w-100">
Login
</button>

</form>

<div class="text-center mt-3">

Don't have account?

<a href="register.php"
class="text-success text-decoration-none">
Register
</a>

</div>

</div>
</div>
</div>
</div>

<?php include '../includes/footer.php'; ?>