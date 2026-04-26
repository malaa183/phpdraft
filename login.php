<?php
session_start();
include("connection.php");

if (isset($_POST["btn"])) {

    $email = $_POST["email"];
    $pass  = $_POST["password"];

    $res = mysqli_query($connection, "SELECT * FROM admin WHERE email='$email' AND password='$pass'");

    if (mysqli_num_rows($res) > 0) {
        $_SESSION["user"] = $email;

        echo "<script>
        alert('Login Successful');
        window.location='show.php';
        </script>";
    } else {
        echo "<script>alert('Invalid login');</script>";
    }
}
?>

<form method="POST">
<input type="email" name="email" placeholder="Email"><br>
<input type="password" name="password" placeholder="Password"><br>
<button name="btn">Login</button>
</form>