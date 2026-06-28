<?php
$pageTitle = "Gallery | Katete Community Secondary School";

include("admin/config.php");
include("includes/header.php");
include("includes/navbar.php");
?>

<section class="hero" style="min-height:60vh;">

<div class="container">

<h1>School Gallery</h1>

<p>Photos from school activities and events.</p>

</div>

</section>

<section class="py-5">

<div class="container">

<div class="section-title">

<h2>Photo Gallery</h2>

</div>

<div class="row">

<?php

$result = mysqli_query($conn,"SELECT * FROM gallery ORDER BY created_at DESC");

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<img
src="uploads/gallery/<?php echo htmlspecialchars($row['image']); ?>"
class="card-img-top"
style="height:250px; object-fit:cover;">

<div class="card-body">

<h5 class="card-title">

<?php echo htmlspecialchars($row['title']); ?>

</h5>

<p class="text-muted">

<?php echo date("d M Y",strtotime($row['created_at'])); ?>

</p>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="col-12">

<div class="alert alert-info">

No gallery photos uploaded yet.

</div>

</div>

<?php

}

?>

</div>

</div>

</section>

<?php include("includes/footer.php"); ?>