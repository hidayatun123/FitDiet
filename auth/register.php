<?php include '../includes/header.php'; ?>

<div class="container">

<div class="row justify-content-center align-items-center vh-100">

<div class="col-lg-4 col-md-6">

<div class="text-center mb-4">
    <h1 class="title-green fw-bold">
        FitDiet
    </h1>

    <p class="text-muted">
        Create your healthy journey
    </p>
</div>

<div class="card card-custom p-4">

<div class="text-center mb-3">
<img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=500"
class="img-fluid rounded-4"
style="height:180px; object-fit:cover;">
</div>

<form
action="register-process.php"
method="POST"
enctype="multipart/form-data">

<div class="mb-3">
<label>Full Name</label>
<input
type="text"
name="full_name"
class="form-control rounded-4 p-3"
required>
</div>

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

<div class="mb-3">
<label>Age</label>
<input
type="number"
name="age"
class="form-control rounded-4 p-3">
</div>

<div class="mb-3">
<label>Weight (kg)</label>
<input
type="number"
step="0.1"
name="weight"
class="form-control rounded-4 p-3">
</div>

<div class="mb-3">
<label>Height (cm)</label>
<input
type="number"
step="0.1"
name="height"
class="form-control rounded-4 p-3">
</div>


<label>Photo</label>

<input
type="file"
name="photo"
class="form-control rounded-4 p-3">

</div>

<button
type="submit"
class="btn btn-green w-100">

<div class="mb-3">

Register

</button>

</form>

<div class="text-center mt-3">
Already have account?

<a href="login.php"
class="text-success text-decoration-none">
Login
</a>
</div>

</div>
</div>
</div>
</div>

<?php include '../includes/footer.php'; ?>