<?php
include("connection.php");

$id = $_GET['id'];

mysqli_query($connection, "Edit FROM users WHERE id='$id'");

echo "<script>
alert('Updated Successfully');
window.location='show.php';
</script>";
?>