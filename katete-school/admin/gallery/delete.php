<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:../index.php");
    exit();
}

include("../config.php");

if(isset($_GET['id'])){

    $id = (int)$_GET['id'];

    $result = mysqli_query($conn,"SELECT image FROM gallery WHERE id=$id");

    if($row = mysqli_fetch_assoc($result)){

        $imagePath = "../../uploads/gallery/".$row['image'];

        if(file_exists($imagePath)){
            unlink($imagePath);
        }

        mysqli_query($conn,"DELETE FROM gallery WHERE id=$id");
    }
}

header("Location:index.php");
exit();
?>