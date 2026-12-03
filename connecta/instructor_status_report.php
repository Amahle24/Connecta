<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'instructor') {
  echo "Access denied.";
  exit;
}

$instructor_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT subject, message, status, submitted_at 
                        FROM instructor_reports 
                        WHERE instructor_id = ? 
                        ORDER BY submitted_at DESC");
$stmt->bind_param("i", $instructor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Reports</title>
  <style>
    body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f9f9f9;
}
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 200px;
    height: 100%;
    background: #111;
    color: #fff;
    padding-top: 20px;
    z-index: 1;

}

.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    padding: 12px;
    color: white;
    text-decoration: none;
    margin: 2px 0;
}

.sidebar a:hover, .sidebar a.active {
    background: orange;
    color: black;
}

.logout {
    display: block;
    margin: 20px auto;
    padding: 10px;
    width: 80%;
    background: red;
    color: white;
    border: none;
    cursor: pointer;
}

    /* Container */
.main-content {
  max-width: 800px;
  margin: 2rem auto;
  padding: 1rem;
  font-family: 'Segoe UI', sans-serif;
}

/* Report Card */
.report-card {
  background-color: #f4faff;
  border-left: 4px solid #0078d4;
  padding: 1rem 1.5rem;
  margin-bottom: 1.5rem;
  border-radius: 6px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.report-card h3 {
  margin-top: 0;
  font-size: 1.2rem;
  color: #0078d4;
}

.report-card p {
  margin: 0.5rem 0;
  line-height: 1.5;
  color: #333;
}

/* Status Tag */
.report-card p strong {
  color: #444;
}

.report-card .status {
  display: inline-block;
  padding: 0.3rem 0.6rem;
  border-radius: 4px;
  font-size: 0.85rem;
  font-weight: bold;
  text-transform: uppercase;
}

.status-open {
  background-color: #fff3cd;
  color: #856404;
}

.status-resolved {
  background-color: #d4edda;
  color: #155724;
}
  </style>
</head>
<body>
    <div class="sidebar">
        <h2>Connecta</h2>
        <a href="dashboard_instructor.php">Dashboard</a>
        <a href="#">Profile</a>
        <a href="view_course.php">My courses</a>
        <a href="earnings.php">Earnings</a>
        <a href="sec_header.php">Upload Material</a>
        <a href="#">Student feedbacks</a>
        <a href="instructor_report.php"class="active">Report</a>
        <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>
  <div class="main-content">
    <h2>My Submitted Reports</h2>
    <?php
    if ($result->num_rows === 0) {
      echo "<p>You haven’t submitted any reports yet.</p>";
    } else {
      while ($row = $result->fetch_assoc()) {
        echo "<div class='report-card'>";
        echo "<h3>" . htmlspecialchars($row['subject']) . "</h3>";
        echo "<p><strong>Status:</strong> " . htmlspecialchars($row['status']) . "</p>";
        echo "<p><strong>Submitted:</strong> " . htmlspecialchars($row['submitted_at']) . "</p>";
        echo "<p>" . nl2br(htmlspecialchars($row['message'])) . "</p>";
        echo "</div>";
      }
    }
    ?>
  </div>
</body>
</html>