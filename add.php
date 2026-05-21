<?php
$conn=mysqli_connect("localhost","root","","student_db");

include 'db.php';

if(isset($_POST['submit']))
    {
        $name=$_POST['name'];
        $email=$_POST['email'];
        $course=$_POST['course'];
        $phone=$_POST['phone'];
        $query="INSERT INTO students(name,email,course,phone)
        VALUES('$name','$email','$course','$phone')";

        $result=mysqli_query($conn,$query);

        if($result)
            {
                echo "Student Added Successfully";
            }

            else 
                {
                    echo "Error !";
                }


    }

?>


<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h2>Add Student</h2>

<form method="POST">

    <input type="text" name="name" placeholder="Enter Name"><br><br>

    <input type="email" name="email" placeholder="Enter Email"><br><br>

    <input type="text" name="course" placeholder="Enter Course"><br><br>

    <input type="text" name="phone" placeholder="Enter Phone"><br><br>

    <button type="submit" name="submit">Add Student</button>

</form>

</body>
</html>