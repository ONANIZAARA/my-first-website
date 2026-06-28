<?php
$pageTitle = "News | Katete Community Secondary School";

include('admin/config.php');
include('includes/header.php');
include('includes/navbar.php');
?>

<section class="hero" style="min-height:60vh;">
<div class="container">
<h1>School News</h1>
<p>Latest updates and announcements.</p>
</div>
</section>

<section class="py-5">

<div class="container">

<div class="section-title">
<h2>Latest News</h2>
</div>

<?php

$result = mysqli_query($conn,"SELECT * FROM news ORDER BY created_at DESC");

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="card shadow p-4 mb-4">

<h3><?php echo htmlspecialchars($row['title']); ?></h3>

<p class="text-muted">

<?php echo date("d M Y",strtotime($row['created_at'])); ?>

</p>

<p>

<?php echo nl2br(htmlspecialchars($row['summary'])); ?>

</p>

<a href="news-details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">

Read More

</a>

</div>

<?php

}

}else{

?>

<div class="alert alert-info">

No news has been published yet.

</div>

<?php

}

?>

</div>

</section>

<?php include('includes/footer.php'); ?>