<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location:../index.php");
    exit();
}

include("../config.php");

$message = "";

if (isset($_POST['save'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        $fileName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];

        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($extension, $allowed)) {

            $newName = time() . "_" . preg_replace("/[^A-Za-z0-9_\.-]/", "_", $fileName);

            $uploadPath = "../../uploads/gallery/" . $newName;

            if (move_uploaded_file($tmpName, $uploadPath)) {

    echo "Upload successful: " . $uploadPath;

} else {

    die("Upload failed. Path: " . $uploadPath);
}

                if (mysqli_query($conn, $sql)) {
                    header("Location:index.php");
                    exit();
                } else {
                    $message = "<div class='alert alert-danger'>Database error.</div>";
                }

            } else {
                $message = "<div class='alert alert-danger'>Failed to upload image.</div>";
            }

        } else {
            $message = "<div class='alert alert-warning'>Only JPG, JPEG, PNG and GIF images are allowed.</div>";
        }

    } else {
        $message = "<div class='alert alert-warning'>Please select an image.</div>";
    }
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="main">

<?php include("../includes/topbar.php"); ?>

<div class="content">

<div class="card">

<div class="card-header bg-primary text-white">
<h3>Add Gallery Photo</h3>
</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Photo Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Select Image</label>
<input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif" required>
</div>

<button type="submit" name="save" class="btn btn-primary">
Upload Photo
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