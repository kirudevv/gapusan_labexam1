<?php
include "db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$sql = "UPDATE students SET is_deleted = 1 WHERE student_id='$id'";
mysqli_query($conn, $sql);

header("Location: index.php");
?>