<?php
session_start();
include 'db.php'; // DB connection

$status = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_number = trim($_POST['id_number']);
    $transaction_id = trim($_POST['transaction_id']);

    if (empty($id_number) && empty($transaction_id)) {
        $error = "Please enter either your ID number or transaction reference.";
    } else {
        $sql = "SELECT e.enrollment_id, e.id_number, e.transaction_id, e.payment_status, e.created_at, 
                       c.title AS course_title, c.price 
                FROM enrollments e
                JOIN courses c ON e.course_id = c.course_id
                WHERE e.id_number = ? OR e.transaction_id = ? 
                ORDER BY e.created_at DESC
                LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $id_number, $transaction_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $status = $result->fetch_assoc();
        } else {
            $error = "No record found for given details.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Status Check</title>
  <link rel="stylesheet" href="enrol.css">
</head>
<body>
  <header>
    <img src="icons/logo2.png" alt="Logo" style="height:70px; margin:20px;">
  </header>

  <div class="enroll-box">
    <h2>Check Your Enrollment Status</h2>

    <form method="POST">
      <label>Enter your South African ID Number</label>
      <input type="text" name="id_number" placeholder="e.g. 9801011234081">

      <p style="text-align:center;">— OR —</p>

      <label>Enter your Transaction Reference</label>
      <input type="text" name="transaction_id" placeholder="e.g. ENR-65f3a91d2c9">

      <div class="form-buttons">
        <a href="index.php" class="back-btn">← Back</a>
        <button type="submit" class="yellow-btn">Check Status</button>
      </div>
    </form>

    <?php if ($error): ?>
      <p style="color:red; margin-top:20px;"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($status): ?>
      <div style="margin-top:30px; padding:20px; border:1px solid #ddd; border-radius:8px;">
        <h3>Enrollment Details</h3>
        <p><strong>Course:</strong> <?= htmlspecialchars($status['course_title']) ?> (R<?= number_format($status['price'], 2) ?>)</p>
        <p><strong>Transaction ID:</strong> <?= $status['transaction_id'] ?></p>
        <p><strong>Payment Status:</strong> 
          <span style="color:<?= $status['payment_status']=='paid' ? 'green' : ($status['payment_status']=='pending' ? 'orange' : 'red') ?>;">
            <?= ucfirst($status['payment_status']) ?>
          </span>
        </p>
        <p><strong>Date:</strong> <?= date("d M Y H:i", strtotime($status['created_at'])) ?></p>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>
