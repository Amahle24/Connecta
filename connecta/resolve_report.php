<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resolve'])) {
  $id = $_POST['report_id'];
  $stmt = $conn->prepare("UPDATE instructor_reports SET status = 'resolved' WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: admin_review.php");
  exit;
}
?>