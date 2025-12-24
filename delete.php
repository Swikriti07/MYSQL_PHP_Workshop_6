<?php
require 'db.php';

$id = $_GET['id'];

// Delete student
$stmt = $conn->prepare("DELETE FROM students WHERE id=?");
$stmt->execute([$id]);
?>
