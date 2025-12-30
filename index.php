<?php
include "db.php";

$stmt = $conn->prepare("SELECT * FROM students");
$stmt->execute();
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <style>
        table {
        border-collapse: collapse;
        width: 70%; 
        }
        th, td { 
            border: 1px solid black;
            padding: 8px; 
            text-align: center; 
        }
        a { 
        text-decoration: none; 
        margin: 5px; 
        text-align: center;
        }
        
    </style>
</head>
<body>

<h2>Students List</h2>

<a href="add.php">➕ Add New Student ➕ </a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $student): ?>
    <tr>
        <td><?= $student['id'] ?></td>
        <td><?= $student['name'] ?></td>
        <td><?= $student['email'] ?></td>
        <td><?= $student['course'] ?></td>
        <td>
            <a href="edit.php?id=<?= $student['id'] ?>">✏ Edit</a>
            <a href="delete.php?id=<?= $student['id'] ?>" onclick="return confirm('Are you sure?')">🗑 Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
