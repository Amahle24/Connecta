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
<style>
  /* instructor_status.css */

body {
  margin: 0;
  font-family: 'Segoe UI', Roboto, sans-serif;
  background: linear-gradient(to right, #f5f7fa, #c3cfe2);
  color: #333;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}

.form-box {
  background-color: #fff;
  padding: 2rem 2.5rem;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  max-width: 600px;
  width: 100%;
  animation: fadeIn 0.6s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

h2 {
  text-align: center;
  color: #2c3e50;
  margin-bottom: 1.5rem;
  font-size: 1.8rem;
}

.status-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 1.5rem;
}

.status-table th,
.status-table td {
  padding: 0.75rem 1rem;
  text-align: left;
  border-bottom: 1px solid #e0e0e0;
}

.status-table th {
  background-color: #f0f4f8;
  color: #34495e;
  font-weight: 600;
  width: 40%;
}

.status-table td {
  color: #555;
}

.status-table tr:last-child td {
  font-weight: bold;
  color: #2c3e50;
}

.form-buttons {
  text-align: center;
}

.back-btn {
  display: inline-block;
  padding: 0.6rem 1.2rem;
  background-color: #3498db;
  color: #fff;
  text-decoration: none;
  border-radius: 6px;
  transition: background-color 0.3s ease;
}

.back-btn:hover {
  background-color: #2980b9;
}
</style>
</head>
<body>

<div class="form-box">
  <h2>My Application Status</h2>

  <?php if ($instructor): ?>
    <table class="status-table">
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
