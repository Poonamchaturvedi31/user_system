<?php
session_start();
include 'config/db.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $Full_Name = mysqli_real_escape_string($conn, $_POST['Full_Name']);
    $Age = $_POST['age'];
    $Gender = $_POST['gender'];
    $Mobile_No = mysqli_real_escape_string($conn, $_POST['mobile']);
    $Address = mysqli_real_escape_string($conn, $_POST['address']);
    $Office_Address = mysqli_real_escape_string($conn, $_POST['office_address']);
    $Pincode = mysqli_real_escape_string($conn, $_POST['pincode']);

    $check = "SELECT * FROM users WHERE email='$email' OR username='$username'";
    $result = mysqli_query($conn, $check);
    
    if(mysqli_num_rows($result) > 0){
        $msg = "<div class='alert alert-danger py-2'>Username or Email already exists!</div>";
    } else {
        $sql = "INSERT INTO `users` (`username`, `email`, `password`, `Full_Name`, `Age`, `Gender`, `Mobile_No`, `Address`, `Office_Address`, `Pincode`) 
                VALUES ('$username', '$email', '$password', '$Full_Name', '$Age', '$Gender', '$Mobile_No', '$Address', '$Office_Address', '$Pincode')";
        
        if(mysqli_query($conn, $sql)) {
            header("Location: login.php?signup=success");
            exit();
        } else {
            $msg = "<div class='alert alert-danger py-2'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - UserSystem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body
         {
           background: url('../images/bg.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }
        .overlay {
            background: rgba(0, 0, 0, 0.4);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }
        .card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border: none;
        }
        .form-control, .form-select {
            border: 1px solid #ddd;
            padding: 10px 15px;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }
        .btn-primary {
            background: #0d6efd;
            border: none;
            padding: 12px;
        }
    </style>
</head>
<body>
    <div class="overlay">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <!-- Main Card -->
                    <div class="card shadow-lg rounded-4 mb-3">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="text-center mb-4">Sign Up</h2>
                            
                            <?php echo $msg; ?>
                            
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small text-muted">Username</label>
                                        <input type="text" name="username" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small text-muted">Email</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small text-muted">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small text-muted">Full Name</label>
                                    <input type="text" name="Full_Name" class="form-control" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small text-muted">Age</label>
                                        <input type="number" name="age" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small text-muted">Gender</label>
                                        <select name="gender" class="form-select" required>
                                            <option value="">Select</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small text-muted">Mobile No</label>
                                    <input type="text" name="mobile" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small text-muted">Address</label>
                                    <textarea name="address" class="form-control" rows="2" required></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small text-muted">Office Address</label>
                                    <textarea name="office_address" class="form-control" rows="2" required></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small text-muted">Pincode</label>
                                    <input type="text" name="pincode" class="form-control" required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 fw-bold">Sign Up</button>
                                
                                <div class="text-center mt-3">
                                    <a href="#" class="text-decoration-none text-muted small">Forgot password?</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Bottom Card -->
                    <div class="card shadow rounded-4">
                        <div class="card-body text-center py-3">
                            <span class="text-muted">Already have an account? </span>
                            <a href="login.php" class="text-decoration-none fw-bold">Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>