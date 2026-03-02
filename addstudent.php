<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";
 
$message = "";
 
if (isset($_POST['save'])) {
    $student_id = $_POST['student_id'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
 
  if ($student_id == "" && $full_name == "" && $email == "" && $course == "") {
    $message = "Cannot leave empty fields";
  } else {
    $sql = "INSERT INTO students (student_id, full_name, email, course)
            VALUES ('$student_id', '$full_name', '$email', '$course')";
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Student Record</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:sans-serif;background:#fff;color:#000;display:flex;justify-content:center;align-items:center;height:100vh;}
        .form-container{background:#fff;border:1px solid #000;padding:20px;width:90%;max-width:400px;}
        h2{text-align:center;margin-bottom:15px;}
        label{display:block;margin-top:10px;font-weight:bold;}
        input{width:100%;padding:6px;border:1px solid #000;margin-top:4px;}
        input:focus{outline:none;border-color:#91B500;}
        button{width:100%;margin-top:15px;padding:8px;background:#91B500;color:#000;border:none;cursor:pointer;}
        button:hover{background:#82a000;}
        .error{color:#000;background:#fdd;padding:6px;margin-bottom:10px;display:none;}
        .error:not(:empty){display:block;}
    </style>
</head>
<body>
<div class="form-container">
    <h2>Add Student Record</h2>
    <p class="error"><?php echo $message; ?></p>
 
<form method="post">
    <label>Student ID*</label><br>
    <input type="text" name="student_id"><br><br>

    <label>Full Name*</label><br>
    <input type="text" name="full_name"><br><br>
 
    <label>Email*</label><br>
    <input type="email" name="email"><br><br>
 
    <label>Course</label><br>
    <input type="text" name="course"><br><br>
 
    <div class="form-actions">
        <button type="submit" name="save" class="save-btn">Save Student</button>
        <a href="index.php"><button type="button" class="cancel-btn">Cancel</button></a>
    </div>
</form>
</div>
</body>
</html>