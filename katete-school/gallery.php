<?php
$pageTitle="Gallery | Katete Community Secondary School";
include('includes/header.php');
include('includes/navbar.php');
?>

<section class="hero" style="min-height:60vh;">
<div class="container">
<h1>School Gallery</h1>
<p>Moments captured at our school.</p>
</div>
</section>

<section class="py-5">

<div class="container">

<div class="section-title">

<h2>Photo Gallery</h2>

<p>Images will be updated regularly.</p>

</div>

<div class="row">

<?php for($i=1;$i<=6;$i++){ ?>

<div class="col-md-4 mb-4">

<img src="https://placehold.co/600x400?text=School+Photo"

class="img-fluid rounded shadow">

</div>

<?php } ?>

</div>

</div>

</section>

<?php include('includes/footer.php'); ?>