<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['withdrawal_id'];
  $reason = $_POST['reason'] ?? '';

  if (isset($_POST['approve'])) {
    $stmt = $conn->prepare("UPDATE withdrawals SET status = 'approved' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
  } elseif (isset($_POST['reject'])) {
    $stmt = $conn->prepare("UPDATE withdrawals SET status = 'rejected' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Optional: log rejection reason
    $stmt = $conn->prepare("INSERT INTO withdrawal_rejections (withdrawal_id, reason) VALUES (?, ?)");
    $stmt->bind_param("is", $id, $reason);
    $stmt->execute();
  }

  header("Location: admin_review.php");
  exit;
}
?>