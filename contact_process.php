<?php

include 'db.php';

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$sql = "INSERT INTO contact(fullname, email, phone, subject, message)
VALUES ('$fullname', '$email', '$phone', '$subject', '$message')";

if(mysqli_query($conn, $sql)){
    echo "Message Sent Successfully";
} else {
    echo "Error";
}

?>