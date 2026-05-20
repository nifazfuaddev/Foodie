<?php
include 'db.php';
$email=$_POST['email'];
$pass=$_POST['pass'];
$sql = "INSERT INTO login(email,pass)
VALUES('$email','$pass')";

if(mysqli_query($conn,$sql))
    {
        echo "Login Successfull";

    }
    else
        {
            echo "Login Failed";
        }

?>