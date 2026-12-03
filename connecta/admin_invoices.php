<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin - Payment Invoices</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>
<div class="main-content">


  <h2>Welcome Admin</h2>
  <p> < Payment invoices</p>
  <div class="invoice-container">
<?php
  $sql = "SELECT * FROM invoices ORDER BY issued_date DESC";
  $result = $conn->query($sql);

  while($row = $result->fetch_assoc()) {
?>
  <div class="invoice-row">
    <div class="invoice-left">
      <p><strong>Invoice</strong></p>
      <p>Date:<?php echo $row['issued_date']; ?></p>
      <p>Student:<?php echo $row['student_id']; ?></p>
    </div>
    <div class="invoice-right">
      <p><strong><?php echo $row['invoice_id']; ?></strong></p>
      <p><strong>R<?php echo number_format($row['amount'], 2); ?></strong></p>
    </div>
  </div>
<?php
  }
?>
  </div>
</div>

<script src="assets/js/search.js"></script>
</body>
</html>