<?php

session_start();

if(!isset($_SESSION['admin'])){

header("Location:index.php");

exit();

}

include("includes/header.php");

include("includes/sidebar.php");

?>

<div class="main">

<?php include("includes/topbar.php"); ?>

<div class="content">

<div class="row">

<div class="col-md-3 mb-4">

<div class="card-box bg-primary">

<h2>0</h2>

<p>News Articles</p>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card-box bg-success">

<h2>0</h2>

<p>Gallery Photos</p>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card-box bg-warning">

<h2>0</h2>

<p>Staff Members</p>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card-box bg-danger">

<h2>0</h2>

<p>Events</p>

</div>

</div>

</div>

<div class="card mt-4">

<div class="card-header">

<h4>Welcome to the Administration Panel</h4>

</div>

<div class="card-body">

<p>

Welcome to the Katete Community Secondary School Content Management System.

Use the menu on the left to manage news, gallery, staff, events, and website settings.

</p>

</div>

</div>

</div>

</div>

<?php

include("includes/footer.php");

?>