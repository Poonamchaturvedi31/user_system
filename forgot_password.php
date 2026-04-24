<?php
include 'config/db.php';
$msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $token = bin2hex(random_bytes(50));

    $sql = "UPDATE users SET reset_token='$token' WHERE email='$email'";
    if(mysqli_query($conn, $sql) && mysqli_affected_rows($conn) > 0){
        $reset_link = "http://localhost/user_system/reset_password.php?token=$token";
        $msg = "<p class='success'>Reset link generated:</p><p style='font-size:12px;word-break:break-all;text-align:center;'><a href='$reset_link'>$reset_link</a></p>";
    } else {
        $msg = "<p class='error'>Email not found!</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password • UserSystem</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="wrapper">
        <div class="box">
            <div class="logo">UserSystem</div>
            <p style="text-align:center;color:#8e8e8e;margin-bottom:20px;">Enter your email to reset password</p>
            <?php echo $msg; ?>
            <form method="POST">
                <div class="form-group"><input type="email" name="email" placeholder="Email" required></div>
                <button type="submit" class="btn">Send Reset Link</button>
            </form>
        </div>
        <div class="signup-box"><a href="login.php">Back to login</a></div>
    </div>
</body>
</html>