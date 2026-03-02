<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include "db.php";
$student_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS student_id FROM students"))['student_id'];
$full_name= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS full_name FROM students"))['full_name'];
$email = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS email FROM students"))['email'];
$course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS course FROM students"))['course'];

$sql = "SELECT * FROM students WHERE is_deleted = 0";
$result = $conn->query($sql);

$records = [];
if ($result->num_rows > 0){
    while($row=$result->fetch_assoc()){
        $records[] = $row;
    }

}
$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:sans-serif;background:#fff;color:#000;}
        .container{max-width:1000px;margin:0 auto;padding:20px;}
        h2{text-align:center;margin-bottom:20px;}
        .header-actions{margin-bottom:20px;}
        button,.btn{background:#91B500;color:#000;border:none;padding:8px 16px;cursor:pointer;}
        button:hover,.btn:hover{background:#82a000;}
        .card{border:1px solid #000;margin-bottom:15px;}
        .card-header{background:#000;color:#fff;padding:8px;}
        .card-body{padding:8px;}
        .card-actions{display:flex;gap:8px;margin-top:8px;}
        .edit-btn{background:#91B500;color:#000;}
        .delete-btn{background:#000;color:#fff;}
        .logout-link{text-align:right;margin-bottom:10px;}
        .logout-link a{color:#91B500;text-decoration:none;}
        .no-records{text-align:center;}
    </style>
</head>
<body>
<div class="container">
    <div class="logout-link">
        Welcome, <strong><?php echo $_SESSION['username']; ?></strong> | <a href="logout.php">Logout</a>
    </div>
    <h2>STUDENT RECORDS</h2>
    <div class="header-actions">
        <button class="btn"><a href="addstudent.php" style="color: white; text-decoration: none;">+ Add Student</a></button>
    </div>
<?php if (!empty($records)): ?>
    <?php foreach ($records as $record): ?>
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h4><?php echo htmlspecialchars($record["full_name"]); ?></h4>
                </div>
                <div class="card-body">
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($record["email"]); ?></p>
                    <p><strong>Student ID:</strong> <?php echo htmlspecialchars($record["student_id"]); ?></p>
                    <p><strong>Course:</strong> <?php echo htmlspecialchars($record["course"]); ?></p>
                    <div class="card-actions">
                        <a href="editstudent.php?id=<?php echo $record['student_id']; ?>" class="btn edit-btn">Edit</a>
                        <a href="deletestudent.php?id=<?php echo $record['student_id']; ?>" class="btn delete-btn" onclick="return confirm('Delete this student?');">Delete</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="no-records">No student records found.</p>
<?php endif; ?>
</div>
</body>
</html>