<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Course Review Panel</title>
  <style>
body {
  font-family: 'Segoe UI', sans-serif;
  background-color: #f9fafb;
  margin: 0;
  padding: 2rem;
  color: #1f2937;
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

.main-content {
    margin-left: 190px;
    padding: 20px;
}

h1 {
  font-size: 1.8rem;
  color: #2563eb;
  margin-top: 3rem;
  margin-bottom: 1.5rem;
  border-bottom: 2px solid #e5e7eb;
  padding-bottom: 0.5rem;
}

.course-card,
.withdrawal-card,
.report-card,
.instructor-card,
.proof-card {
  background-color: #ffffff;
  border: 1px solid #e5e7eb;
  border-left: 6px solid #2563eb;
  border-radius: 10px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  box-shadow: 0 4px 12px rgba(0,0,0,0.04);
}

.course-card h3,
.withdrawal-card h3,
.report-card h3,
.instructor-card h3,
.proof-card h3 {
  font-size: 1.4rem;
  margin-bottom: 1rem;
  color: #1f2937;
}

p {
  margin: 0.5rem 0;
  font-size: 1rem;
}

form {
  margin-top: 1rem;
  background-color: #f9fafb;
  padding: 1rem;
  border-radius: 8px;
  border: 1px solid #e5e7eb;
}

textarea {
  width: 100%;
  padding: 0.8rem;
  font-size: 1rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  resize: vertical;
  margin-top: 0.8rem;
}

.button-group {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
}

button {
  background-color: #2563eb;
  color: #fff;
  border: none;
  padding: 0.6rem 1.2rem;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

button[name="reject"] {
  background-color: #ef4444;
}

button[name="resolve"] {
  background-color: #10b981;
}

button:hover {
  opacity: 0.9;
}

a {
  color: #2563eb;
  text-decoration: underline;
}

a:hover {
  text-decoration: none;
}
  </style>
</head>
<body>

    <div class="sidebar">
        <h2>Connecta</h2>
        <a href="dashboard.php"class="active">Dashboard</a>
        <a href="student_section.php">Student Section</a>
        <a href="instructor_section.php">Instructor Section</a>
        <a href="classes.php">Classes</a>
        <a href="admin_invoices.php">Payment Invoice</a>
        <a href="report.php">Reports</a>
        <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>
     <div class="main-content">
<h1>Pending Course Approvals</h1>

<?php
include 'db.php';

$result = $conn->query("SELECT * FROM courses WHERE status = 'pending_approval'");

while ($course = $result->fetch_assoc()) {
  echo "<div class='course-card'>";
  echo "<h3>" . htmlspecialchars($course['title']) . "</h3>";
  echo "<form method='POST' action='review_course.php'>
          <input type='hidden' name='course_id' value='{$course['id']}'>
          <div class='button-group'>
            <button name='approve'>Approve</button>
            <button name='reject'>Reject</button>
          </div>
          <textarea name='reason' placeholder='Reason if rejected'></textarea>
        </form>";
  echo "</div>";
}
?>

<h1>Pending Withdrawal Requests</h1>

<?php
$withdrawals = $conn->query("SELECT w.*, u.first_name, u.last_name 
                             FROM withdrawals w 
                             JOIN users u ON w.instructor_id = u.user_id 
                             WHERE w.status = 'pending'");

if (!$withdrawals) {
  echo "<p>Withdrawal query failed: " . $conn->error . "</p>";
  exit;
}

while ($w = $withdrawals->fetch_assoc()) {
  // render withdrawal card
  echo "<div class='withdrawal-card'>";
  echo "<h3>Instructor: " . htmlspecialchars($w['first_name'] . ' ' . $w['last_name']) . "</h3>";
  echo "<p>Amount: R" . number_format($w['amount'], 2) . "</p>";
  echo "<p>Requested at: " . htmlspecialchars($w['requested_at']) . "</p>";
  echo "<form method='POST' action='review_withdrawal.php'>
          <input type='hidden' name='withdrawal_id' value='{$w['id']}'>
          <div class='button-group'>
            <button name='approve'>Approve</button>
            <button name='reject'>Reject</button>
          </div>
          <textarea name='reason' placeholder='Reason if rejected'></textarea>
        </form>";
  echo "</div>";
}
?>

<h1>Instructor Reports</h1>

<?php
$reports = $conn->query("SELECT r.*, u.first_name, u.last_name FROM instructor_reports r 
                         JOIN users u ON r.instructor_id = u.user_id 
                         WHERE r.status = 'open'");

while ($r = $reports->fetch_assoc()) {
  echo "<div class='report-card'>";
  echo "<h3>" . htmlspecialchars($r['subject']) . "</h3>";
  echo "<p><strong>Instructor:</strong> " . htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) . "</p>";
  echo "<p>" . nl2br(htmlspecialchars($r['message'])) . "</p>";
  echo "<form method='POST' action='resolve_report.php'>
          <input type='hidden' name='report_id' value='{$r['id']}'>
          <button name='resolve'>Mark as Resolved</button>
        </form>";
  echo "</div>";
}
?>

<h1>Pending Instructor Applications</h1>

<?php
$instructors = $conn->query("SELECT i.*, u.first_name, u.last_name, u.email 
                             FROM instructors i 
                             JOIN users u ON i.user_id = u.user_id 
                             WHERE i.status = 'pending'");

if (!$instructors) {
  echo "<p>Instructor query failed: " . $conn->error . "</p>";
  exit;
}

while ($i = $instructors->fetch_assoc()) {
  echo "<div class='instructor-card'>";
  echo "<h3>" . htmlspecialchars($i['first_name'] . ' ' . $i['last_name']) . "</h3>";
  echo "<p><strong>Email:</strong> " . htmlspecialchars($i['email']) . "</p>";
  echo "<p><strong>Qualification:</strong> " . htmlspecialchars($i['qualification']) . "</p>";
  echo "<p><strong>Experience:</strong> " . htmlspecialchars($i['experience']) . "</p>";
  echo "<p><strong>Field:</strong> " . htmlspecialchars($i['field']) . "</p>";

echo "<p><strong>ID Document:</strong> <a href='" . htmlspecialchars($i['id_document']) . "' target='_blank'>View</a></p>";
echo "<p><strong>CV:</strong> <a href='" . htmlspecialchars($i['cv']) . "' target='_blank'>View</a></p>";
echo "<p><strong>Qualification Docs:</strong> <a href='" . htmlspecialchars($i['qualification_docs']) . "' target='_blank'>View</a></p>";

  echo "<form method='POST' action='review_instructor.php'>
          <input type='hidden' name='instructor_id' value='{$i['instructor_id']}'>
          <div class='button-group'>
            <button name='approve'>Approve</button>
            <button name='reject'>Reject</button>
          </div>
          <textarea name='reason' placeholder='Reason if rejected'></textarea>
        </form>";
  echo "</div>";
}
?>
<h1>Pending Payment Proofs</h1>

<?php
$proofs = $conn->query("
  SELECT p.*, s.first_name, c.title 
  FROM payment_proofs p
  JOIN users s ON p.student_id = s.user_id
  JOIN courses c ON p.course_id = c.id
  WHERE p.status = 'pending'
");

if (!$proofs) {
  echo "<p>Payment proof query failed: " . $conn->error . "</p>";
  exit;
}

while ($p = $proofs->fetch_assoc()) {
  echo "<div class='proof-card'>";
  echo "<h3>Student: " . htmlspecialchars($p['first_name']) . "</h3>";
  echo "<p><strong>Course:</strong> " . htmlspecialchars($p['title']) . "</p>";
  echo "<p><strong>Notes:</strong> " . nl2br(htmlspecialchars($p['notes'])) . "</p>";
  echo "<p><strong>Submitted at:</strong> " . htmlspecialchars($p['submitted_at']) . "</p>";
  echo "<p><strong>File:</strong> <a href='uploads/instructors/" . htmlspecialchars($row['file_path']) . "'>View Proof</a></p>";

  echo "<form method='POST' action='review_proof.php'>
          <input type='hidden' name='proof_id' value='{$p['id']}'>
          <input type='hidden' name='student_id' value='{$p['student_id']}'>
          <input type='hidden' name='course_id' value='{$p['course_id']}'>
          <div class='button-group'>
            <button name='approve'>Approve</button>
            <button name='reject'>Reject</button>
          </div>
          <textarea name='reason' placeholder='Reason if rejected'></textarea>
        </form>";
  echo "</div>";
}
?>

<h1>Student Issue Reports</h1>

<?php


$issues = $conn->query("
  SELECT i.*, u.first_name, u.last_name
  FROM issues i
  JOIN users u ON i.student_id = u.user_id
  WHERE i.status = 'pending'
");

if (!$issues) {
  echo "<p>Issue query failed: " . $conn->error . "</p>";
  exit;
}

while ($issue = $issues->fetch_assoc()) {
  echo "<div class='issue-card'>";
  echo "<h3>" . htmlspecialchars($issue['issue_type']) . "</h3>";
  echo "<p><strong>Student:</strong> " . htmlspecialchars($issue['first_name'] . ' ' . $issue['last_name']) . "</p>";
  echo "<p><strong>Description:</strong> " . nl2br(htmlspecialchars($issue['description'])) . "</p>";
  echo "<p><strong>Submitted at:</strong> " . htmlspecialchars($issue['created_at']) . "</p>";

  if (!empty($issue['screenshot'])) {
    echo "<p><strong>Screenshot:</strong> <a href='" . htmlspecialchars($issue['screenshot']) . "' target='_blank'>View</a></p>";
  }

  echo "<form method='POST' action='review_issue.php'>
          <input type='hidden' name='issue_id' value='{$issue['issue_id']}'>
          <div class='button-group'>
            <button name='resolve'>Mark as Resolved</button>
            <button name='flag'>Flag for Review</button>
          </div>
          <textarea name='admin_notes' placeholder='Add notes or follow-up steps'></textarea>
        </form>";
  echo "</div>";
}
?>
</div>
</body>
</html>