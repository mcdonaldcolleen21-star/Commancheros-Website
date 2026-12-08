<?php
include "includes/db.php";

if (isset($_POST['submit'])) {

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$sql = "INSERT INTO registrations (fullname, email, phone) VALUES ('$fullname', '$email', '$phone')";
if (mysqli_query($conn, $sql)) {
    echo "Registration successful!";
} else {
  echo "Registration failed: ";
}
}

?>
