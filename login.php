<?php
require 'connections.php';
session_start();
if (isset($_SESSION["login"])) {
    header("location: Dashboard.php");
}

if (isset($_POST['submit'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT id ,password FROM admin WHERE email='$email'");
    $row = mysqli_fetch_assoc($result);
    if (mysqli_num_rows($result) > 0) {
        if ($password == $row["password"]) {
            session_start();

            $_SESSION["login"] = true;
            $_SESSION["id"] = $row["id"];

            header("location: Dashboard.php");
        } else {
            echo "<script>alert('wrong password');  </script>";
        }
    } else {
        echo "<script>alert('User does not Registered');  </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="registerFORMS.css">
    <title>Document</title>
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
                <h2>Log-in Form</h2>
                <form action="" method="post">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <!-- <input type="checkbox" name="Stay_login" id="">Stay login -->
                    <button type="submit" name="submit">Log-in</button>
                </form>

            </div>
            <div class="signup-container">
                <h3>register you information if you are a new ADMIN here, Click on this button bellow from here</h3>
                <a href="./signup.php">sign_up</a>
            </div>
        </div>
    </div>

</body>

</html>