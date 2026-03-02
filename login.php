<?php
session_start();

$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Accept any username and password entered
    if ($username != "" && $password != "") {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $message = "Please enter username and password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        /* simplified monochrome + lime accent */
        * { margin:0;padding:0;box-sizing:border-box; }
        body {
            font-family: sans-serif;
            background: #fff;
            color: #000;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .form-container {
            background:#fff;
            padding:30px;
            border:1px solid #000;
            width:90%;
            max-width:360px;
        }
        h2 { text-align:center; margin-bottom:20px; }
        .error { color:#000; background:#fdd; padding:8px; margin-bottom:12px; display:none; }
        .error:not(:empty){display:block;}
        label { display:block; margin-top:10px; font-weight:bold; }
        input { width:100%;padding:8px;border:1px solid #000;margin-top:4px; }
        input:focus { outline:none; border-color:#91B500; }
        button {
            width:100%;margin-top:20px;padding:10px;
            background:#91B500;color:#000;border:none;cursor:pointer;
        }
        button:hover { background:#82a000; }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Login</h2>
    <p class="error"><?php echo $message; ?></p>
    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username" placeholder="Enter any username" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" placeholder="Enter any password" required><br><br>
        
        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>