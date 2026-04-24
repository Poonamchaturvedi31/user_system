<?php
include 'config/db.php';
$msg = "";

if(!isset($_GET['token'])){
    die("Invalid request!");
}

$token = $_GET['token'];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $sql = "UPDATE users SET password='$password', reset_token=NULL WHERE reset_token='$token'";
    if(mysqli_query($conn, $sql) && mysqli_affected_rows($conn) > 0){
        header("Location: login.php?reset=success");
        exit();
    } else {
        $msg = "<p class='error'>Invalid or expired token!</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Password • UserSystem</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="wrapper">
        <div class="box">
            <div class="logo">UserSystem</div>
            <p style="text-align:center;color:#8e8e8e;margin-bottom:20px;">Enter new password</p>
            <?php echo $msg; ?>
            <form method="POST">
                <div class="form-group"><input type="password" name="password" placeholder="New Password" required></div>
                <button type="submit" class="btn">Update Password</button>
            </form>
        </div>
    </div>
</body>
</html>