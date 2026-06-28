<?php

session_start();

if(isset($_SESSION['admin'])){

header("Location: dashboard.php");

exit();

}

include("includes/header.php");

?>

<div class="login-card">

<div class="logo">

KC

</div>

<h3 class="text-center mb-3">

Admin Login

</h3>

<p class="text-center text-muted mb-4">

Katete Community Secondary School

</p>

<form action="auth.php" method="POST">

<div class="mb-3">

<label class="form-label">

Username

</label>

<input

type="text"

name="username"

class="form-control"

placeholder="Enter username"

required>

</div>

<div class="mb-4">

<label class="form-label">

Password

</label>

<input

type="password"

name="password"

class="form-control"

placeholder="Enter password"

required>

</div>

<button

type="submit"

class="btn-login">

<i class="fas fa-sign-in-alt"></i>

Login

</button>

</form>

<hr>

<p class="text-center text-muted">

Version 1.0

</p>

</div>

<?php

include("includes/footer.php");

?>