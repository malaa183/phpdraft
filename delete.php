<?php
include("connection.php");

$id = $_GET['id'];

mysqli_query($connection, "DELETE FROM users WHERE id='$id'");

echo "<script>
alert('Deleted Successfully');
window.location='show.php';
</script>";
?>