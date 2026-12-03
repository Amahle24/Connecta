<?php
session_start();
include 'db.php';

// Get course ID from URL or form
$course_id = $_GET['course_id'] ?? $_POST['course_id'] ?? null;
$student_id = $_SESSION['user_id'] ?? null;

// Redirect to login if not logged in
if (!$student_id) {
  $_SESSION['redirect_after_login'] = 'enroll.php?course_id=' . $course_id;
  header("Location: login.php");
  exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($course_id && $student_id) {
    // Check if already enrolled
    $check = $conn->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
    $check->bind_param("ii", $student_id, $course_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
      $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id, progress, completed) VALUES (?, ?, 0, 0)");
      $stmt->bind_param("ii", $student_id, $course_id);
      $stmt->execute();
      $stmt->close();
    }

    $check->close();
    header("Location: student_dashboard.php");
    exit;
  }
}

// Load course details
$course = null;
if ($course_id) {
  $stmt = $conn->prepare("SELECT title, amount FROM courses WHERE id = ?");
  $stmt->bind_param("i", $course_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $course = $result->fetch_assoc();
  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enroll in Course</title>
  <link rel="stylesheet" href="enrol.css">
</head>
<body>

  <header style="padding:20px;">
    <img src="icons/logo2.png" alt="Connecta Logo" class="footer-logo-img" style="height:70px;">
  </header>

  <div class="enroll-box">
    <h2>Confirm Enrollment</h2>

    <?php if (!$course): ?>
      <p>⚠️ Course not found. Please go back and select a valid course.</p>
      <a href="index.php" class="back-btn">← Back to Catalog</a>
    <?php else: ?>
      <form method="POST">
        <input type="hidden" name="course_id" value="<?= $course_id ?>">

        <h3>Selected Course</h3>
        <p><strong><?= htmlspecialchars($course['title']) ?></strong></p>
        <p><strong>Price:</strong> R<?= number_format($course['amount'], 2) ?></p>

        <p>By clicking continue, you’ll be enrolled in this course and redirected to your dashboard.</p>

        <div class="form-buttons">
          <a href="index.php" class="back-btn">← Back</a>
          <button type="submit" class="yellow-btn">✅ Confirm Enrollment</button>
        </div>
      </form>
    <?php endif; ?>
  </div>

</body>
</html>