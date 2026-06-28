<?php
$pageTitle="Staff | Katete Community Secondary School";
include('includes/header.php');
include('includes/navbar.php');
?>

<section class="hero" style="min-height:60vh;">
<div class="container">
<h1>Our Staff</h1>
<p>Meet our dedicated teaching and non-teaching staff.</p>
</div>
</section>

<section class="py-5">

<div class="container">

<div class="row">

<?php

$staff=[
"Head Teacher",
"Deputy Head Teacher",
"Director of Studies",
"Senior Woman Teacher",
"Senior Man Teacher",
"Bursar"
];

foreach($staff as $member){

?>

<div class="col-md-4 mb-4">

<div class="card shadow border-0 p-4 text-center">

<img src="https://placehold.co/200x200?text=Photo"

class="rounded-circle mx-auto mb-3">

<h4><?php echo $member; ?></h4>

<p>Profile coming soon.</p>

</div>

</div>

<?php } ?>

</div>

</div>

</section>

<?php include('includes/footer.php'); ?>