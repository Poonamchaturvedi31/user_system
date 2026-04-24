<?php
session_start();
include 'config/db.php';
$msg = "";
if(isset($_GET['signup']) && $_GET['signup'] == 'success'){
    $msg = "<p class='success'>Signup successful! Please login.</p>";
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: welcome.php");
            exit();
        } else {
            $msg = "<p class='error'>Invalid password!</p>";
        }
    } else {
        $msg = "<p class='error'>User not found!</p>";
    }
}
?>
<!DOCTYPE html><html><head><title>Login • UserSystem</title><link rel="stylesheet" href="css/style.css"></head>
<body><div class="wrapper">
<div class="box">
<div class="logo">Login</div>
<?php echo $msg; ?>
<form method="POST">
<div class="form-group"><input type="email" name="email" placeholder="Email" required></div>
<div class="form-group"><input type="password" name="password" placeholder="Password" required></div>
<button type="submit" class="btn">Log In</button>
</form>
<div style="text-align:center;margin-top:15px;">
<a href="forgot_password.php" style="color:#00376b;font-size:12px;text-decoration:none;">Forgot password?</a>
</div>
</div>
<div class="signup-box">Don't have an account? <a href="signup.php">Sign up</a></div>
</div>
</body>
</html>