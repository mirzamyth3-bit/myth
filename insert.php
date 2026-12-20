<?php
require "db.php";

$name = trim($_POST["name"]);
$course = trim($_POST["course"]);

$stmt = $pdo->prepare(
  "INSERT INTO students (name, course) VALUES (?, ?)");
$stmt->execute([$name, $course]);

echo "New record created. ID: " . $pdo->lastInsertId();
?>
