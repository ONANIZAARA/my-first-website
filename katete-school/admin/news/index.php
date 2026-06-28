<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:../index.php");
    exit();
}

include("../config.php");
include("../includes/header.php");
include("../includes/sidebar.php");

$result = mysqli_query($conn,"SELECT * FROM news ORDER BY id DESC");
?>

<div class="main">

<?php include("../includes/topbar.php"); ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>News Management</h2>

<a href="add.php" class="btn btn-primary">
<i class="fas fa-plus"></i> Add News
</a>

</div>

<div class="card">

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Title</th>

<th>Date</th>

<th width="180">Actions</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['title']); ?></td>

<td><?= date('d M Y',strtotime($row['created_at'])); ?></td>

<td>

<a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm">

Edit

</a>

<a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">

Delete

</a>

</td>

</tr>

<?php
}
}else{
?>

<tr>

<td colspan="4" class="text-center">

No news has been added yet.

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>