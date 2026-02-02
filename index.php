<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Student List</h2>
<a href="add.php">➕ Add Student</a>
<br><br>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");
while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['course']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
