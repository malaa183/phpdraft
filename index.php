<?php include("connection.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="container mt-5">
    <form method="POST" enctype="multipart/form-data">

        <input type="text" class="form-control mb-3" name="username" placeholder="Enter name" required>
        <input type="email" class="form-control mb-3" name="email" placeholder="Enter email" required>
        <input type="text" class="form-control mb-3" name="specialization" placeholder="Enter specialization" required>
        <input type="file" class="form-control mb-3" name="image" required>

        <button type="submit" name="btn" class="btn btn-primary">Submit</button>
    </form>
</div>

</body>
</html>

<?php
if (isset($_POST['btn'])) {

    $name  = $_POST['username'];
    $email = $_POST['email'];
    $spec  = $_POST['specialization'];

    $imgName = time() . "_" . $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    move_uploaded_file($tmpName, "uploads/" . $imgName);

    $query = "INSERT INTO users (username, useremail, specialization, images_name)
              VALUES ('$name','$email','$spec','$imgName')";

    if (mysqli_query($connection, $query)) {
        echo "<script>
        Swal.fire('Success','Data Added Successfully','success')
        .then(()=> window.location='show.php');
        </script>";
    } else {
        echo mysqli_error($connection);
    }
}
?>