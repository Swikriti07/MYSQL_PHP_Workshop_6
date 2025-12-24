<?php
require 'db.php';
?>

<form method="POST">
    Name: <input type="text" name="name" placeholder="Enter Name"><br>
    <br>
    Email: <input type="text" name="email" placeholder="Enter Email"><br><br>
    Course: <input type="text" name="course" placeholder="Enter Course"><br>
    <br>
    <button name="add">Add</button>
</form>
<?php

if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO students (name,email,course) VALUES (?,?,?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['course']]);
?>