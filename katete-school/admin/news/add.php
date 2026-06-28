<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location:../index.php");
    exit();
}

include("../config.php");

if(isset($_POST['save'])){

$title=mysqli_real_escape_string($conn,$_POST['title']);
$summary=mysqli_real_escape_string($conn,$_POST['summary']);
$content=mysqli_real_escape_string($conn,$_POST['content']);

$sql="INSERT INTO news(title,summary,content)
VALUES('$title','$summary','$content')";

mysqli_query($conn,$sql);

header("Location:index.php");
exit();

}

include("../includes/header.php");
include("../includes/sidebar.php");

?>

<div class="main">

<?php include("../includes/topbar.php"); ?>

<div class="content">

<div class="card">

<div class="card-header bg-primary text-white">

<h3>Add News</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">News Title</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Summary</label>

<textarea
name="summary"
class="form-control"
rows="3"></textarea>

</div>

<div class="mb-3">

<label class="form-label">Full Content</label>

<textarea
name="content"
class="form-control"
rows="8"
required></textarea>

</div>

<button
type="submit"
name="save"
class="btn btn-success">

Publish News

</button>

<a href="index.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>