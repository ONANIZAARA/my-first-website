<?php

$host="localhost";

$user="root";

$password="";

$database="katete-school";

$conn=mysqli_connect($host,$user,$password,$database);

if(!$conn){

die("Database Connection Failed");

}

?>