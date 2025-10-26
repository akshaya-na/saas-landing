<?php
$servername = "localhost";
$username = "root";
$password = "achu@1209"; 
$database = "saas_project";

$conn = mysqli_connect($servername, $username, $password, $database);

if(!$conn){
  die("Database connection failed: " . mysqli_connect_error());
}
?>
