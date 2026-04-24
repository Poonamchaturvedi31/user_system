<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome • UserSystem</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="wrapper">
        <div class="box">
            <div class="logo">UserSystem</div>
            <h2 style="text-align:center;margin-bottom:20px;">Welcome, <?php echo $_SESSION['username']; ?>! 🎉</h2>
            <p style="text-align:center;color:#8e8e8e;margin-bottom:20px;">You are logged in successfully.</p>
            <a href="logout.php"><button class="btn">Log Out</button></a>
        </div>
    </div>
</body>
</html>