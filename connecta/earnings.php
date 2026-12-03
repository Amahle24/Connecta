<?php 
session_start();
include 'db.php';
?>
<?php
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'instructor') {
  echo "Access denied.";
  exit;
}
$instructor_id = $_SESSION['user_id'];
$current_month = date('m');
$current_year = date('Y');
// Total Earnings
$stmt = $conn->prepare("SELECT SUM(amount) AS monthly_earnings FROM payments WHERE instructor_id = ? AND MONTH(created_at) = ? AND YEAR(created_at) = ?");
$stmt->bind_param("iii", $instructor_id, $current_month, $current_year);
$stmt->execute();
$total_earnings = $stmt->get_result()->fetch_assoc()['total_earnings'] ?? 0;
// This Month's Earnings
$stmt = $conn->prepare("SELECT SUM(amount) AS monthly_earnings FROM payments WHERE instructor_id = ? AND MONTH(created_at) = ? AND YEAR(created_at) = ?");
$stmt->bind_param("iii", $instructor_id, $current_month, $current_year);
$stmt->execute();
$monthly_earnings = $stmt->get_result()->fetch_assoc()['monthly_earnings'] ?? 0;
// Courses Sold
$stmt = $conn->prepare("SELECT COUNT(*) AS courses_sold FROM enrollments WHERE course_id IN (SELECT id FROM courses WHERE instructor_id = ?)");
$stmt->bind_param("i", $instructor_id);
$stmt->execute();
$courses_sold = $stmt->get_result()->fetch_assoc()['courses_sold'] ?? 0;
// Current Balance (mock logic — replace with real wallet table if needed)
$current_balance = 0.00; // You can fetch this from a wallet table if available
// Withdrawal Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['withdraw'])) {
  if ($current_balance > 0) {
    // Insert withdrawal request
    $stmt = $conn->prepare("INSERT INTO withdrawals (instructor_id, amount, status, requested_at) VALUES (?, ?, 'pending', NOW())");
    $stmt->bind_param("id", $instructor_id, $current_balance);
    $stmt->execute();
    // Reset balance (if using wallet table, update it)
    $current_balance = 0.00;
    $message = "Withdrawal request submitted.";
  } else {
    $message = "Insufficient balance to withdraw.";
  }
}
// Monthly Chart Data
$monthly_data = [];
for ($m = 1; $m <= 12; $m++) {
  $stmt = $conn->prepare("SELECT SUM(amount) AS earnings FROM payments WHERE instructor_id = ? AND MONTH(created_at) = ? AND YEAR(created_at) = ?");
  $stmt->bind_param("iii", $instructor_id, $m, $current_year);
  $stmt->execute();
  $earnings = $stmt->get_result()->fetch_assoc()['earnings'] ?? 0;
  $monthly_data[] = round($earnings, 2);
}
?>
<?php 
// Fetch current balance (replace with real logic if using wallet table)
$current_balance = 0.00;
// Example: calculate balance from payments minus withdrawals
$stmt = $conn->prepare("SELECT SUM(amount) FROM payments WHERE instructor_id = ?");
$stmt->bind_param("i", $instructor_id);
$stmt->execute();
$total_paid = $stmt->get_result()->fetch_row()[0] ?? 0;
$stmt = $conn->prepare("SELECT SUM(amount) FROM withdrawals WHERE instructor_id = ? AND status IN ('pending', 'approved')");
$stmt->bind_param("i", $instructor_id);
$stmt->execute();
$total_withdrawn = $stmt->get_result()->fetch_row()[0] ?? 0;
$current_balance = $total_paid - $total_withdrawn;
// Handle withdrawal request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['withdraw'])) {
  if ($current_balance > 0) {
    $stmt = $conn->prepare("INSERT INTO withdrawals (instructor_id, amount, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("id", $instructor_id, $current_balance);
    $stmt->execute();
    $message = "Withdrawal request submitted for R" . number_format($current_balance, 2);
    $current_balance = 0.00;
  } else {
    $message = "Insufficient balance to withdraw.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="earnings.css">
</head>
<body>
<div class="container">
    <div class="sidebar">
        <h2>Connecta</h2>
        <a href="dashboard_instructor.php">Dashboard</a>
        <a href="edit_instructor_profile.php">Profile</a>
        <a href="view_course.php">My courses</a>
        <a href="earnings.php"class="active">Earnings</a>
        <a href="sec_header.php">Upload Material</a>
        <a href="instructor_messages.php">Student feedbacks</a>
        <a href="instructor_report.php">Report</a>
        <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>
 <div class="main-content"> 
  <h1>Earnings Overview</h1>
 <?php if (isset($message)) echo "<p class='notification'>$message</p>"; ?>
<div class="earnings-overview">
  <div class="earnings-box">
    <h3>Total Earnings</h3>
    <p>R<?php echo number_format($total_earnings, 2); ?></p>
  </div>
  <div class="earnings-box">
    <h3>This Month</h3>
    <p>R<?php echo number_format($monthly_earnings, 2); ?></p>
  </div>
  <div class="earnings-box">
    <h3>Courses Sold</h3>
    <p><?php echo $courses_sold; ?></p>
  </div>
</div>
<div class="notification">
  <strong>Current Balance:</strong> R<?php echo number_format($current_balance, 2); ?>
  <form method="POST" style="margin-top: 1rem;">
    <button type="submit" name="withdraw" class="withdraw-btn">Withdraw</button>
  </form>
</div>
<div class="chart-section">
  <h2>Monthly Earnings (R)</h2>
  <canvas id="earningsChart" width="600" height="300"></canvas>
 <!-- Define monthlyEarnings first -->
<script>
  const monthlyEarnings = <?php echo json_encode($monthly_data); ?>;
</script>
<!-- Then render the chart -->
<script>
  const ctx = document.getElementById('earningsChart').getContext('2d');
  const earningsChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: [
        'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
        'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
      ],
      datasets: [{
        label: 'Monthly Earnings (R)',
        data: monthlyEarnings,
        borderColor: '#0078d4',
        backgroundColor: 'rgba(0, 120, 212, 0.1)',
        fill: true,
        tension: 0.3,
        pointRadius: 4,
        pointBackgroundColor: '#0078d4'
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: value => 'R' + value
          }
        }
      }
    }
  });
</script>
</div>
</div>

<script>
  const monthlyEarnings = <?php echo json_encode($monthly_data); ?>;
</script>
</body>
</html>