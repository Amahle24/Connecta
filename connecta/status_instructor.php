<?php
include 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("No application ID provided.");
}

$stmt = $conn->prepare("SELECT * FROM instructors WHERE instructor_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$instructor = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Application Status</title>
<link rel="stylesheet" href="instructor_status.css">
</head>
<body>

<div class="form-box">
  <h2>My Application Status</h2>

  <?php if ($instructor): ?>
    <table class="status-table">
      <tr><th>Residency</th><td><?php echo htmlspecialchars($instructor['residency_status']); ?></td></tr>
      <tr><th>ID Number</th><td><?php echo htmlspecialchars($instructor['id_number']); ?></td></tr>
      <tr><th>Passport</th><td><?php echo htmlspecialchars($instructor['passport_number']); ?></td></tr>
      <tr><th>Work Permit</th><td><?php echo htmlspecialchars($instructor['work_permit_number']); ?></td></tr>
      <tr><th>Qualification</th><td><?php echo htmlspecialchars($instructor['qualification']); ?></td></tr>
      <tr><th>Experience</th><td><?php echo nl2br(htmlspecialchars($instructor['experience'])); ?></td></tr>
      <tr><th>Field</th><td><?php echo htmlspecialchars($instructor['field']); ?></td></tr>
      <tr><th>Address</th><td>
        <?php echo htmlspecialchars($instructor['street_number']." ".$instructor['street_name'].", ".$instructor['suburb'].", ".$instructor['city'].", ".$instructor['province']." ".$instructor['postal_code']); ?>
      </td></tr>
      <tr><th>Application Status</th>
        <td><strong><?php echo ucfirst($instructor['status']); ?></strong></td>
      </tr>
    </table>
  <?php else: ?>
    <p>No application found.</p>
  <?php endif; ?>

  <div class="form-buttons">
    <a href="index.php" class="back-btn">← Back to Home</a>
  </div>
</div>

</body>
</html>
