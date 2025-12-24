<?php
require 'db.php';

if (isset($_POST['add'])) {
    try {
        $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['email'], $_POST['course']]);
        echo "Student added successfully!";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<form method="POST">
    Name: <input type="text" name="name" placeholder="Enter Name" required><br><br>
    Email: <input type="email" name="email" placeholder="Enter Email" required><br><br>
    Course: <input type="text" name="course" placeholder="Enter Course" required><br><br>
    <button type="submit" name="add">Add</button>
</form>
