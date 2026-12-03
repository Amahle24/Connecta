<?php
include 'db.php';

// Example: get all enrollments with course details
$sql = "SELECT e.enrollment_id, e.id_number, c.title AS course_title, c.price, 
               e.payment_status, e.status, e.enrolled_at
        FROM enrollments e
        JOIN courses c ON e.course_id = c.course_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enrollment Status</title>
  <link rel="stylesheet" href="status.css">
</head>
<body>
  <div class="status-container">
    <h2>Enrollment Status</h2>
    <table>
      <thead>
        <tr>
          <th>Enrollment ID</th>
          <th>ID Number</th>
          <th>Course</th>
          <th>Price</th>
          <th>Payment Status</th>
          <th>Status</th>
          <th>Enrolled At</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['enrollment_id']) ?></td>
              <td><?= htmlspecialchars($row['id_number']) ?></td>
              <td><?= htmlspecialchars($row['course_title']) ?></td>
              <td>R<?= number_format($row['price'], 2) ?></td>
              <td><?= htmlspecialchars($row['payment_status']) ?></td>
              <td><?= htmlspecialchars($row['status']) ?></td>
              <td><?= htmlspecialchars($row['enrolled_at']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7">No enrollments found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
