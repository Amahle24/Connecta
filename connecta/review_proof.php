<?php
session_start();
include 'db.php';

$proof_id = $_POST['proof_id'] ?? null;
$student_id = $_POST['student_id'] ?? null;
$course_id = $_POST['course_id'] ?? null;
$reason = $_POST['reason'] ?? '';
$approved = isset($_POST['approve']);

if (!$proof_id || !$student_id || !$course_id) {
  die("Missing required data.");
}

if ($approved) {
  // 1. Update payment_proofs status
  $stmt = $conn->prepare("UPDATE payment_proofs SET status = 'approved' WHERE id = ?");
  $stmt->bind_param("i", $proof_id);
  $stmt->execute();

  // 2. Enroll the student
  $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id, progress, completed) VALUES (?, ?, '0%', 'no')");
  $stmt->bind_param("ii", $student_id, $course_id);
  $stmt->execute();

  // 3. Log instructor earnings
  $course_stmt = $conn->prepare("SELECT instructor_id, amount FROM courses WHERE id = ?");
  $course_stmt->bind_param("i", $course_id);
  $course_stmt->execute();
  $course_data = $course_stmt->get_result()->fetch_assoc();

  if ($course_data) {
    $instructor_id = $course_data['instructor_id'];
    $amount = $course_data['amount'];
    $share = $amount * 0.7;

    $earn_stmt = $conn->prepare("INSERT INTO instructor_earnings (instructor_id, course_id, amount, earned_at) VALUES (?, ?, ?, NOW())");
    $earn_stmt->bind_param("iid", $instructor_id, $course_id, $share);
    $earn_stmt->execute();

    // 4. Insert payment record
    $transaction_ref = uniqid("txn_");
    $payment_stmt = $conn->prepare("
      INSERT INTO payments (student_id, course_id, instructor_id, amount, currency, payment_method, status, transaction_ref, created_at)
      VALUES (?, ?, ?, ?, 'ZAR', 'manual', 'completed', ?, NOW())
    ");
    $payment_stmt->bind_param("iiids", $student_id, $course_id, $instructor_id, $amount, $transaction_ref);
    $payment_stmt->execute();
  }

  echo "<p>✅ Payment approved and student enrolled.</p>";
} else {
  // Reject the proof
  $stmt = $conn->prepare("UPDATE payment_proofs SET status = 'rejected', notes = CONCAT(notes, '\nAdmin reason: ', ?) WHERE id = ?");
  $stmt->bind_param("si", $reason, $proof_id);
  $stmt->execute();

  echo "<p>❌ Payment proof rejected.</p>";
}

echo "<a href='admin_dashboard.php'>← Back to Dashboard</a>";
?>