<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course_id = $_SESSION['course_id']; // must be set after saving title/description

  $student_limit = $_POST['student_limit'] ?? 0;
  $skill_level = $_POST['Novice']; // name="Novice" in your select
  $difficulty_level = $_POST['difficulty'];
  $is_public = isset($_POST['public_course']) ? 1 : 0;
  $enable_qa = isset($_POST['enable_qa']) ? 1 : 0;
  $course_type = $_POST['course_type'];
  $is_paid = ($course_type === 'paid') ? 1 : 0;
  $amount = $is_paid ? $_POST['amount'] : null;

  $stmt = $conn->prepare("INSERT INTO course_settings (course_id, student_limit, skill_level, difficulty_level, is_public, enable_qa, is_paid, amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("iissiiid", $course_id, $student_limit, $skill_level, $difficulty_level, $is_public, $enable_qa, $is_paid, $amount);

  if ($stmt->execute()) {
    echo "Course settings saved successfully.";
    // redirect or continue to next section
  } else {
    echo "Error: " . $stmt->error;
  }
}
?>