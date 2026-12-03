<?php
session_start();
include 'db.php';

$student_id = $_SESSION['user_id'] ?? null;
$course_id = $_POST['course_id'] ?? null;
$rating = $_POST['rating'] ?? null;
$comment = trim($_POST['comment'] ?? '');

if (!$student_id || !$course_id || !$rating || !$comment) {
  die("Missing review data.");
}

// Save review
$stmt = $conn->prepare("INSERT INTO course_reviews (student_id, course_id, rating, comment, submitted_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("iiis", $student_id, $course_id, $rating, $comment);
$stmt->execute();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Review Submitted</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9fafb;
      padding: 2rem;
      color: #333;
    }
    .thank-you {
      background-color: #ffffff;
      border: 1px solid #e5e7eb;
      padding: 2rem;
      border-radius: 8px;
      max-width: 600px;
      margin: auto;
      text-align: center;
    }
    .contact-btn {
      background-color: #2563eb;
      color: #fff;
      padding: 0.6rem 1.2rem;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      display: inline-block;
      margin-top: 1rem;
    }
    .back-btn {
  display: inline-block;
  margin-top: 2rem;
  background-color: #6b7280;
  color: #fff;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
}
  </style>
</head>
<body>
  <div class="thank-you">
    <p>✅ Thank you for your feedback!</p>
    <p>Go back to dahboard to download your certificate</p>
    <a href="student_courses.php" class="back-btn">← Go Back to Dashboard</a>
    <a href="contact_instructor.php?course_id=<?= $course_id ?>" class="contact-btn">send Instructor a message</a>
  </div>
</body>
</html>