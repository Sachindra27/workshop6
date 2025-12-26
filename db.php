<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

$conn = mysqli_connect($host, $username, $password, $dbname);

if ($conn) {
    echo "Database connected successfully!";
} else {
    echo "Database connection failed: " . mysqli_connect_error();
}
?>
