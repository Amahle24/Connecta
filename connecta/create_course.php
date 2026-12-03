<?php
session_start();
include 'db.php';

$instructor_id = $_SESSION['user_id']; // Replace with actual logic
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$course_type = $_POST['course_type'] ?? 'free';
$amount = 0.00;

if ($title === '' || $description === '') {
  die("Title and description are required.");
}

// Handle paid course logic
if ($course_type === 'paid') {
  $amount = floatval($_POST['amount'] ?? 0);
  if ($amount <= 0) {
    die("⚠️ Please enter a valid amount for paid course.");
  }
}

// ✅ Create course with course_type and amount
$stmt = $conn->prepare("INSERT INTO courses (instructor_id, title, description, course_type, amount, status) VALUES (?, ?, ?, ?, ?, 'draft')");
$stmt->bind_param("isssd", $instructor_id, $title, $description, $course_type, $amount);
$stmt->execute();

$course_id = $stmt->insert_id;
$_SESSION['course_id'] = $course_id;

echo "<p style='color:green;'>Course saved as draft. You can now build your course.</p>";
echo "<script>setTimeout(() => window.location.href = 'sec_header.php', 2000);</script>";
?>


<script>
document.addEventListener('DOMContentLoaded', function () {
  const paidRadio = document.getElementById('paid');
  const freeRadio = document.getElementById('free');
  const amountBox = document.getElementById('amount-box');

  function toggleAmountBox() {
    amountBox.style.display = paidRadio.checked ? 'block' : 'none';
  }

  paidRadio.addEventListener('change', toggleAmountBox);
  freeRadio.addEventListener('change', toggleAmountBox);

  toggleAmountBox(); // initialize on load
});
</script>