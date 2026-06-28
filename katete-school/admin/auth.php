<?php

session_start();

include("config.php");

$username=$_POST['username'];

$password=$_POST['password'];

$sql="SELECT * FROM admins

WHERE username='$username'

AND password='$password'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==1){

$row=mysqli_fetch_assoc($result);

$_SESSION['admin']=$row['fullname'];

header("Location: dashboard.php");

exit();

}

else{

echo "<script>

alert('Invalid Username or Password');

window.location='index.php';

</script>";

}

?>