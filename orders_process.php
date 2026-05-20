<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname'] ?? '');
    $phone    = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $email    = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $address  = mysqli_real_escape_string($conn, $_POST['address'] ?? '');

    $sql = "INSERT INTO orders (fullname, phone, email, address)
            VALUES ('$fullname', '$phone', '$email', '$address')";

    if (mysqli_query($conn, $sql)) {
        echo "Message Sent Successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} else {
    echo "Direct access not allowed.";
}

?>