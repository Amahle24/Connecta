<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $instructor_id = $_POST['instructor_id'];
  $reason = trim($_POST['reason'] ?? '');

  if (isset($_POST['approve'])) {
    $stmt = $conn->prepare("UPDATE instructors SET status = 'approved' WHERE instructor_id = ?");
    $stmt->bind_param("i", $instructor_id);
    $stmt->execute();
    // Optional: notify instructor via email
  }

  if (isset($_POST['reject'])) {
    $stmt = $conn->prepare("UPDATE instructors SET status = 'rejected' WHERE instructor_id = ?");
    $stmt->bind_param("i", $instructor_id);
    $stmt->execute();
    // Optional: log or send rejection reason
  }

  header("Location: admin_dashboard.php"); // or wherever your admin panel lives
  exit;
}
?>