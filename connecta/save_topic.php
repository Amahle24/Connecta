<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course_id = intval($_POST['course_id'] ?? 0);
  $instructor_id = $_SESSION['user_id'] ?? 0;
  $title = trim($_POST['title'] ?? '');
  $description = trim($_POST['description'] ?? '');

  // Confirm course belongs to instructor
  $check = $conn->prepare("SELECT id FROM courses WHERE id = ? AND instructor_id = ?");
  $check->bind_param("ii", $course_id, $instructor_id);
  $check->execute();
  $result = $check->get_result();

  if ($result->num_rows === 0) {
    echo "❌ Invalid course ID or unauthorized access.";
    exit;
  }

  $stmt = $conn->prepare("INSERT INTO topics (course_id, title, description, created_at) VALUES (?, ?, ?, NOW())");
  if (!$stmt) {
    echo "❌ Prepare failed: " . $conn->error;
    exit;
  }

  $stmt->bind_param("iss", $course_id, $title, $description);
  $success = $stmt->execute();

  if ($success) {
    $topic_id = $stmt->insert_id;
    echo "✅ Topic saved with ID: $topic_id";
  } else {
    echo "❌ Execute failed: " . $stmt->error;
  }
} else {
  echo "❌ Invalid request method.";
}
?>