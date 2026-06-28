<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:../index.php");
    exit();
}

include("../config.php");
include("../includes/header.php");
include("../includes/sidebar.php");

$result = mysqli_query($conn,"SELECT * FROM gallery ORDER BY id DESC");
?>

<div class="main">

<?php include("../includes/topbar.php"); ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Gallery Management</h2>

<a href="add.php" class="btn btn-primary">
<i class="fas fa-plus"></i> Add Photo
</a>

</div>

<div class="card">

<div class="card-body">

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Title</th>
<th>Image</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['title']); ?></td>

<td>

<img src="../../uploads/gallery/<?= htmlspecialchars($row['image']); ?>" width="120">

</td>

<td>

<a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm">Edit</a>

<a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>