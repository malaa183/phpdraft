<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<section class="vh-100 gradient-custom">
<div class="container py-5 h-100">
<div class="row d-flex justify-content-center align-items-center h-100">
<div class="col-12 col-md-8 col-lg-6 col-xl-5">

<div class="card bg-dark text-white" style="border-radius: 1rem;">
<div class="card-body p-5 text-center">

<div class="mb-md-5 mt-md-4 pb-5">
<h2 class="fw-bold mb-2 text-uppercase">Register</h2>

<form method="POST">
<input type="text" class="form-control mb-3" name="name" placeholder="Enter your name" required>
<input type="email" class="form-control mb-3" name="email" placeholder="Enter your email" required>
<input type="password" class="form-control mb-3" name="password" placeholder="Enter your password" required>

<button name="btn" class="btn btn-outline-light btn-lg w-100">Register</button>
</form>

</div>

<p>Already have an account? <a href="login.php" class="text-white-50">Login</a></p>

</div>
</div>

</div>
</div>
</div>
</section>
</body>
</html>
<script>
<?php
include("connection.php");
include("check.php");
if(isset($_POST["btn"])){

$username = $_POST["username"];
$username = $_POST["email"];
$username = $_POST["password"];


$query = mysql_query($connection,
"INSERT INTO 'Admin'('name','email','password') VALUES ('$Username','$useremail','password')");

if($query) {
  echo '<script>
  swal.fire({
  title: "drag me!",
  icon:"success";
  draggable: true;
  });
  </script>';
}
}
?>