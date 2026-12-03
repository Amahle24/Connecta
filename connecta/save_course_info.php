<?php
session_start();
include 'db.php';

$instructor_id = $_SESSION['user_id']; // or however you're storing it
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';

if ($title === '' || $description === '') {
  die("Title and description are required.");
}

// ✅ Insert course with status 'draft'
$stmt = $conn->prepare("INSERT INTO courses (instructor_id, title, description, status) VALUES (?, ?, ?, 'draft')");
$stmt->bind_param("iss", $instructor_id, $title, $description);
$stmt->execute();

$course_id = $stmt->insert_id;
$_SESSION['course_id'] = $course_id; // ✅ Now available for topics, lessons, etc.

echo "Course created with ID: $course_id";
?>