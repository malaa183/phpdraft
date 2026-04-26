<?php include("connection.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="container mt-4">

<a href="index.php" class="btn btn-primary mb-3">Add Data</a>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Spec</th>
<th>Image</th>
<th>Action</th>
</tr>

<?php
$res = mysqli_query($connection, "SELECT * FROM users");

while ($row = mysqli_fetch_assoc($res)) {
?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['username']; ?></td>
<td><?= $row['useremail']; ?></td>
<td><?= $row['specialization']; ?></td>
<td><img src="uploads/<?= $row['images_name']; ?>" width="60"></td>

<td>
<a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm delete-btn">Delete</a>
<a href="update.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm update-btn">Update</a>

</td>

</tr>
<?php } ?>

</table>
</div>

<script>
document.querySelectorAll('.delete-btn').forEach(btn=>{
    btn.addEventListener('click', function(e){
        e.preventDefault();
        let url = this.href;

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't delete this!",
            icon: 'warning',
            showCancelButton: true
        }).then((result)=>{
            if(result.isConfirmed){
                window.location = url;
            }
        });
    });
});

document.querySelectorAll('.Update-btn').forEach(btn=>{
    btn.addEventListener('click', function(e){
        e.preventDefault();
        let url = this.href;

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't Update this!",
            icon: 'warning',
            showCancelButton: true
        }).then((result)=>{
            if(result.isConfirmed){
                window.location = url;
            }
        });
    });
});

</script>

</body>
</html>