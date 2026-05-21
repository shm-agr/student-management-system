<?php
$conn=mysqli_connect("localhost","root","","student_db");
include 'db.php';

$query = "SELECT * FROM students";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>

    <style>

        table {
            border-collapse: collapse;
            width: 80%;
            margin: auto;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        h2 {
            text-align: center;
        }

        .btn {
            display: block;
            width: 120px;
            margin: 20px auto;
            padding: 10px;
            text-align: center;
            background: black;
            color: white;
            text-decoration: none;
        }

    </style>

</head>

<body>

<h2>Student List</h2>

<a class="btn" href="add.php">Add Student</a>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Phone</th>
    <th>Action</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result)) {

?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['email']; ?></td>

    <td><?php echo $row['course']; ?></td>

    <td><?php echo $row['phone']; ?></td>
     
    <td>
        <a href="edit.php?id=<?php echo $row['id'] ?>">
            Edit
        </a>

        |
        
        <a href="delete.php?id=<?php echo $row['id']; ?>">
         Delete  
        </a>
    </td>

</tr>

<?php
}
?>

</table>

</body>
</html>