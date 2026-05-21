<?php
$conn=mysqli_connect("localhost","root","","student_db");

include 'db.php';

$id=$_GET['id'];

$query="DELETE FROM students WHERE id=$id";

$result=mysqli_query($conn,$query);

if($result)
    {
         
        header("Location:index.php");
        exit();
    }
else{

echo "Deletion Failed !";

}