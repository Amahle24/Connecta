<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'instructor') {
  echo "Access denied.";
  exit;
}

$instructor_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $subject = $_POST['subject'];
  $message = $_POST['message'];

  $stmt = $conn->prepare("INSERT INTO instructor_reports (instructor_id, subject, message) VALUES (?, ?, ?)");
  $stmt->bind_param("iss", $instructor_id, $subject, $message);
  $stmt->execute();

  $success = "Your report has been submitted.";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Report an Issue</title>
  <link rel="stylesheet" href="report.css">
<style>

</style>
</head>
<body>
<div class="sidebar">
        <h2>Connecta</h2>
        <a href="dashboard_instructor.php">Dashboard</a>
        <a href="edit_instructor_profile.php">Profile</a>
        <a href="view_course.php">My courses</a>
        <a href="earnings.php">Earnings</a>
        <a href="sec_header.php">Upload Material</a>
        <a href="instructor_messages.php">Student feedbacks</a>
        <a href="instructor_report.php"class="active">Report</a>
        <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>
  <div class="report-container">
    <h2>Report an Issue</h2>
    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
    <form method="POST">
      <label>Subject</label>
      <input type="text" name="subject" required>

      <label>Message</label>
      <textarea name="message" rows="6" required></textarea>

      <button type="submit">Submit Report</button> 
       <button class="report" onclick="window.location.href='instructor_status_report.php'">View report</button>

    </form>
  </div>
</body>
</html>