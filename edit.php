<?php

$conn=mysqli_connect("localhost","root","","student_db");

error_reporting(E_ALL);
ini_set('display_errors',1);

include 'db.php' ;

$id= $_GET['id'];

$query="SELECT * FROM students WHERE id=$id";

$result=mysqli_query($conn,$query);

$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
    {
       $name=$_POST['name'];
       $email=$_POST['email'];
       $course=$_POST['course'];
       $phone=$_POST['phone'];

       $update_query="UPDATE students 
                      SET name='$name',
                      email='$email',
                      course='$course',
                      phone='$phone'
                     WHERE id=$id";

       $update_result=mysqli_query($conn,$update_query);
       
       if($update_result)
        {
            header("Location:index.php");
        }
       else
        {
            echo "Update Failed";
        }

    }
    ?>

    <html>
        <head>
            <title>Edit students</title>
        </head>
        <body>
            <h2>Edit Students</h2>
            <form method="POST">
                <input type="text"
                       name="name"
                       value="<?php echo $row['name'];?>">
                    <br><br>
                <input type="email"
                       name="email"
                       value="<?php echo $row['email'];?>">
                    <br><br>
                <input type="text"
                       name="course"
                       value="<?php echo $row['course'];?>">
                    <br><br>
                <input type="text"
                       name="phone"
                       value="<?php echo $row['phone'];?>">

                <button type="submit" name="update">
                    Update Student
                </button>


            </form>
        </body>
    </html>
