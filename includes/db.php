<?php
// Connect to the website database.
$conn = mysqli_connect("localhost", "root", "", "co-op_bank_commancheros");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}   

?>