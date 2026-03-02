<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$id' AND is_deleted = 0");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    echo "Student not found!";
    exit;
}

if (isset($_POST['update'])){
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);


    $sql = "UPDATE students SET full_name='$full_name', email='$email', course='$course' WHERE student_id='$id'";
    mysqli_query($conn, $sql);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Record</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:sans-serif;background:#fff;color:#000;display:flex;justify-content:center;align-items:center;height:100vh;}
        .form-container{background:#fff;border:1px solid #000;padding:20px;width:90%;max-width:400px;}
        h2{text-align:center;margin-bottom:15px;}
        label{display:block;margin-top:10px;font-weight:bold;}
        input{width:100%;padding:6px;border:1px solid #000;margin-top:4px;}
        input:focus{outline:none;border-color:#91B500;}
        input[readonly]{background:#f5f5f5;}
        button{width:100%;margin-top:15px;padding:8px;background:#91B500;color:#000;border:none;cursor:pointer;}
        button:hover{background:#82a000;}
        .error{color:#000;background:#fdd;padding:6px;margin-bottom:10px;display:none;}
        .error:not(:empty){display:block;}
    </style>
</head>
<body>
<div class="form-container">
    <h2>Edit Student Record</h2>
    <p class="error"><?php echo isset($message) ? $message : ''; ?></p>

    <form method="post">
    <label>Student ID*</label><br>
    <input type="text" name="student_id" value="<?php echo $student['student_id']; ?>" readonly><br><br>

    <label>Full Name*</label><br>
    <input type="text" name="full_name" value="<?php echo htmlspecialchars($student['full_name']); ?>"><br><br>
 
    <label>Email*</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>"><br><br>
 
    <label>Course</label><br>
    <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>"><br><br>
 
    <div class="form-actions">
        <button type="submit" name="update" class="update-btn">Update</button>
        <a href="index.php"><button type="button" class="cancel-btn">Cancel</button></a>
    </div>
</form>
</div>
</body>
</html>