<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:../index.php");
    exit();
}

include("../config.php");

if(isset($_GET['id'])){

    $id = $_GET['id'];

    mysqli_query($conn,"DELETE FROM news WHERE id='$id'");

}

header("Location:index.php");
exit();
?>