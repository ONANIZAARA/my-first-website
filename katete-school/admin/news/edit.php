<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:../index.php");
    exit();
}

include("../config.php");

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM news WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $summary = mysqli_real_escape_string($conn,$_POST['summary']);
    $content = mysqli_real_escape_string($conn,$_POST['content']);

    $sql = "UPDATE news
            SET
            title='$title',
            summary='$summary',
            content='$content'
            WHERE id='$id'";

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

<div class="card-header bg-success text-white">

<h3>Edit News</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Title</label>

<input
type="text"
name="title"
class="form-control"
value="<?php echo htmlspecialchars($row['title']); ?>"
required>

</div>

<div class="mb-3">

<label>Summary</label>

<textarea
name="summary"
class="form-control"
rows="3"><?php echo htmlspecialchars($row['summary']); ?></textarea>

</div>

<div class="mb-3">

<label>Content</label>

<textarea
name="content"
class="form-control"
rows="8"
required><?php echo htmlspecialchars($row['content']); ?></textarea>

</div>

<button
type="submit"
name="update"
class="btn btn-success">

Update News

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