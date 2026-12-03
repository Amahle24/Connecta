<?php
session_start();
include 'db.php';

$student_id = $_SESSION['user_id'] ?? null;
$course_id = $_GET['course_id'] ?? $_POST['course_id'] ?? '';
$notes = $_POST['notes'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (
    !$student_id ||
    !is_numeric($course_id) ||
    intval($course_id) <= 0 ||
    !isset($_FILES['proof_file'])
  ) {
    echo "<p>❌ Missing or invalid course ID. Please try again.</p>";
    exit;
  }

  $target_dir = "uploads/proofs/";
  if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
  }

  $filename = uniqid() . "_" . basename($_FILES["proof_file"]["name"]);
  $target_file = $target_dir . $filename;

  if (move_uploaded_file($_FILES["proof_file"]["tmp_name"], $target_file)) {
    $stmt = $conn->prepare("
      INSERT INTO payment_proofs (student_id, course_id, file_path, notes, status)
      VALUES (?, ?, ?, ?, 'pending')
    ");
    $stmt->bind_param("iiss", $student_id, $course_id, $filename, $notes);
    $stmt->execute();
    echo "<p>✅ Proof submitted. Awaiting admin approval.</p>";
  } else {
    echo "<p>❌ Upload failed. Please try again.</p>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submit Proof of Payment</title>
  <style>
    body {
  font-family: 'Segoe UI', sans-serif;
  background-color: #f9fafb;
  margin: 0;
  padding: 2rem;
  color: #1f2937;
}

form {
  max-width: 600px;
  margin: auto;
  background-color: #ffffff;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.06);
  border-left: 6px solid #ebbd25ff;
}

h2 {
  text-align: center;
  font-size: 1.8rem;
  color: #2563eb;
  margin-bottom: 1.5rem;
}

label {
  display: block;
  margin-top: 1rem;
  font-weight: 600;
  color: #374151;
}

input[type="file"],
textarea {
  width: 100%;
  margin-top: 0.5rem;
  padding: 0.8rem;
  font-size: 1rem;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  background-color: #f9fafb;
}

textarea {
  resize: vertical;
  min-height: 100px;
}

button[type="submit"] {
  margin-top: 1.5rem;
  background-color: #eba625ff;
  color: #fff;
  padding: 0.8rem 1.5rem;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s ease;
}
.back {
  margin-top: 1.5rem;
  background-color: #888888ff;
  color: #fff;
  padding: 0.8rem 1.5rem;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s ease;
}
button[type="submit"]:hover {
  background-color: #1d4ed8;
}
.back:hover {
  background-color: #d88d1dff;
}

p {
  text-align: center;
  font-size: 1rem;
  margin-top: 1rem;
  color: #6b7280;
}
  </style>
</head>
<body>
<?php if (!$course_id): ?>
  <p>❌ No course selected.</p>
<?php else: ?>
  <form action="submit_proof.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="course_id" value="<?= htmlspecialchars($course_id) ?>">
    <label>Upload Proof of Payment:</label>
    <input type="file" name="proof_file" accept=".pdf,.jpg,.jpeg,.png" required>
    <label>Notes (optional):</label>
    <textarea name="notes" rows="3"></textarea>
    <button type="submit">Submit</button>
    <button type="" class="back">Go Back</button>
  </form>
<?php endif; ?>
</body>
</html>
