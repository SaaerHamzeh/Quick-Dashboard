<?php
require 'connections.php';
session_start();
if (isset($_SESSION["login"])) {
    header("location: Dashboard.php");
}

if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];
    $duplicate = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email'");
    if (mysqli_num_rows($duplicate) > 0) {
        echo "<script>alert('E-mail has already taken');  </script>";
    } else {
        if ($confirmpassword == $password) {
            $query = "INSERT INTO admin (fullname, email,password )
                 VALUES ('$fullname', '$email', '$password')";
            mysqli_query($conn, $query);
            echo "<script>alert('Registration successful');  </script>";
            header("location: login.php");
        } else {
            echo "<script>alert('password does not match');  </script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="./bootstrap5/css/bootstrap.css"> -->
    <link rel="stylesheet" href="./registerFORMS.css">
    <link rel="stylesheet" href="./using fontawesome/fontawesome/css/all.css">
    <title>Sign Up Form</title>
</head>

<body>
    <div class="main">
        <div class="description">
            <h1>
                Quick Admin-registration
            </h1>
        </div>
        <div class="section">
            <div class="signup-container">
                <h2>Sign Up Form</h2>
                <form action="" method="post">
                    <input type="text" name="fullname" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="password" name="confirmpassword" placeholder="Password" required>
                    <button type="submit" name="submit">Sign Up</button>
                </form>
            </div>
            <div class="signup-container">
                <h3>If you have previously registered your information, Click on this button bellow to go to the login page, From here</h3>
                <a href="./login.php">log_in</a>
            </div>
        </div>
    </div>
</body>

</html>