<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:../index.php");
    exit();
}

include("../config.php");

$id = (int)$_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM gallery WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(!$row){
    die("Photo not found.");
}

if(isset($_POST['update'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);

    $image = $row['image'];

    if(isset($_FILES['image']) && $_FILES['image']['error']==0){

        $allowed = ['jpg','jpeg','png','gif'];

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if(in_array($ext,$allowed)){

            if(file_exists("../../uploads/gallery/".$image)){
                unlink("../../uploads/gallery/".$image);
            }

            $newImage = time()."_".basename($_FILES['image']['name']);

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                "../../uploads/gallery/".$newImage
            );

            $image = $newImage;
        }
    }

    mysqli_query($conn,"
        UPDATE gallery
        SET
        title='$title',
        image='$image'
        WHERE id=$id
    ");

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

<h3>Edit Gallery Photo</h3>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Photo Title</label>

<input
type="text"
name="title"
class="form-control"
value="<?php echo htmlspecialchars($row['title']); ?>"
required>

</div>

<div class="mb-3">

<label>Current Image</label><br>

<img
src="../../uploads/gallery/<?php echo htmlspecialchars($row['image']); ?>"
width="200">

</div>

<div class="mb-3">

<label>Replace Image (Optional)</label>

<input
type="file"
name="image"
class="form-control">

</div>

<button
type="submit"
name="update"
class="btn btn-success">

Update Photo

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