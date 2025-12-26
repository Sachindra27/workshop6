<?php
include "db.php";

if (isset($_POST['submit'])) {

    $insertStudent = $conn->prepare(
        "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
    );

 
    $insertStudent->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course']
    ]);

    header("Location: index.php");
}
?>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Course: <input type="text" name="course" required><br><br>
    <button type="submit" name="submit">Add Student</button>
</form>
