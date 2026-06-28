<?php

include('admin/config.php');

include('includes/header.php');

include('includes/navbar.php');

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM news WHERE id='$id'");

$row = mysqli_fetch_assoc($result);

?>

<section class="py-5">

<div class="container">

<h2><?php echo htmlspecialchars($row['title']); ?></h2>

<p class="text-muted">

<?php echo date("d M Y",strtotime($row['created_at'])); ?>

</p>

<hr>

<p>

<?php echo nl2br(htmlspecialchars($row['content'])); ?>

</p>

<a href="news.php" class="btn btn-secondary">

Back to News

</a>

</div>

</section>

<?php include('includes/footer.php'); ?>