<?php
session_start();
include 'db.php'; // No session_start here—assume session is already active

// ✅ Check that course_id exists
if (!isset($_SESSION['course_id'])) {
  die("Course ID is missing. Please save course info first.");
}
$course_id = $_SESSION['course_id'];

// ✅ Safely retrieve POST data
$course_benefits = $_POST['course_benefits'] ?? '';
$target_audience = $_POST['target_audience'] ?? '';
$duration_hours = isset($_POST['duration_hours']) ? (int)$_POST['duration_hours'] : 0;
$duration_minutes = isset($_POST['duration_minutes']) ? (int)$_POST['duration_minutes'] : 0;
$requirements = $_POST['requirements'] ?? '';

// ✅ Insert into database
$stmt = $conn->prepare("INSERT INTO course_additional_info (course_id, course_benefits, target_audience, duration_hours, duration_minutes, requirements) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issiis", $course_id, $course_benefits, $target_audience, $duration_hours, $duration_minutes, $requirements);

if ($stmt->execute()) {
  echo "✅ Additional course info saved successfully.";
} else {
  echo "❌ Error: " . $stmt->error;
}
?>