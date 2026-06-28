<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "katete-school";   // Or "katete_school" if that's your database name

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Base URL for the admin panel
define('BASE_URL', '/katete-school/admin/');

?>