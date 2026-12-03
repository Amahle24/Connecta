<?php

// student_auth.php
session_start();
include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, name, password FROM students WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && $password === $user['password']) {
  $_SESSION['student_id'] = $user['id'];
  $_SESSION['student_name'] = $user['name'];
  header("Location: student_dashboard.php");
} else {
  echo "Invalid login.";
}

?>