<?php
include 'db.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE students SET
        name='$_POST[name]',
        email='$_POST[email]',
        course='$_POST[course]'
        WHERE id=$id");

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Edit Student</h2>
<form method="post">
    <input type="text" name="name" value="<?= $row['name']; ?>">
    <input type="email" name="email" value="<?= $row['email']; ?>">
    <input type="text" name="course" value="<?= $row['course']; ?>">
    <button name="update">Update</button>
</form>
</div>
</body>
</html>
