<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "student_db";

$conn = mysqli_connect($host, $user, $password, $dbname);
if(!$conn){
    die("Database Connection Failure: " . mysqli_connect_error());
}
?>