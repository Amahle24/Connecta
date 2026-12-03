<?php
include 'db.php';
session_start();


$student_id = $_SESSION['user_id'] ?? null;

$success = $error = "";

// Fetch unread notifications (max 5)
$notif_sql = "SELECT * FROM notifications WHERE student_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($notif_sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$notifications = $stmt->get_result();

// Fetch user info
$user_sql = "SELECT first_name, last_name, email FROM users WHERE user_id = ?";
$stmt2 = $conn->prepare($user_sql);
$stmt2->bind_param("i", $student_id);
$stmt2->execute();
$user = $stmt2->get_result()->fetch_assoc();

// Handle issue submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $issue_type = trim($_POST['issue_type']);
    $description = trim($_POST['description']);
    $screenshot_path = null;

    // Screenshot upload
    if (!empty($_FILES['screenshot']['name']) && $_FILES['screenshot']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "uploads/issues/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["screenshot"]["name"]);
        $target_file = $upload_dir . $file_name;
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (in_array($file_type, $allowed_types)) {
            if (move_uploaded_file($_FILES["screenshot"]["tmp_name"], $target_file)) {
                $screenshot_path = $target_file;
            } else {
                $error = "⚠️ Failed to upload screenshot.";
            }
        } else {
            $error = "⚠️ Invalid file type. Only JPG, PNG, or GIF allowed.";
        }
    }

    // Insert issue if valid
    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO issues (student_id, issue_type, description, screenshot, status, created_at)
                                VALUES (?, ?, ?, ?, 'pending', NOW())");
        $stmt->bind_param("isss", $student_id, $issue_type, $description, $screenshot_path);

        if ($stmt->execute()) {
            // Create notification
            $message = "Your issue has been submitted successfully! 📨";
            $notif = $conn->prepare("INSERT INTO notifications (student_id, message) VALUES (?, ?)");
            $notif->bind_param("is", $student_id, $message);
            $notif->execute();

            $success = "✅ Your issue has been submitted successfully!";
        } else {
           $error = "❌ Failed to submit issue. Please try again. " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Report Issue</title>

  <script src="https://unpkg.com/feather-icons"></script>
  <style>
    /* Layout */
.dashboard {
  display: flex;
  min-height: 100vh;
  font-family: 'Segoe UI', sans-serif;
  background-color: #f9fafc;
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

/* Main Content */
.main-content {
  flex-grow: 1;
  padding: 30px;
}

/* Topbar */
.topbar {
  margin-left:210px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.topbar h1 {
  font-size: 28px;
  color: #333;
}

.topbar-right {
  position: relative;
}

.icon-wrapper {
  position: relative;
  cursor: pointer;
}

.badge {
  position: absolute;
  top: -6px;
  right: -6px;
  background-color: #ff5252;
  color: #fff;
  font-size: 12px;
  padding: 2px 6px;
  border-radius: 50%;
}

/* Notification Dropdown */
.notification-dropdown {
  position: absolute;
  top: 30px;
  right: 0;
  background-color: #fff;
  border: 1px solid #ddd;
  width: 250px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  display: none;
  z-index: 10;
}

.icon-wrapper:hover .notification-dropdown {
  display: block;
}

.notification-dropdown p {
  margin: 10px;
  font-weight: bold;
}

.notification-dropdown ul {
  list-style: none;
  padding: 0 10px 10px;
  margin: 0;
}

.notification-dropdown li {
  padding: 8px 0;
  border-bottom: 1px solid #eee;
  font-size: 14px;
  color: #555;
}

/* Report Card */
.grid {
  display: flex;
  justify-content: center;
}

.report-card {
  background-color: #fff;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  width: 100%;
  max-width: 600px;
}

.report-card h3 {
  margin-bottom: 20px;
  color: #333;
}

label {
  display: block;
  margin-top: 15px;
  font-weight: bold;
  color: #444;
}

select,
textarea,
input[type="file"] {
  width: 100%;
  margin-top: 8px;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 14px;
  background-color: #fdfdfd;
}

textarea {
  resize: vertical;
  min-height: 100px;
}

.submit-btn {
  margin-top: 20px;
  background-color: #f3a125ff;
  color: #fff;
  border: none;
  padding: 12px 20px;
  font-size: 16px;
  border-radius: 4px;
  cursor: pointer;
  transition: background 0.3s;
}

.submit-btn:hover {
  background-color: #009e8e;
}

/* Feedback Messages */
.success {
  background-color: #e6f9f4;
  color: #00796b;
  padding: 10px;
  border-left: 4px solid #00bfa5;
  margin-bottom: 15px;
  border-radius: 4px;
}

.error {
  background-color: #ffecec;
  color: #d32f2f;
  padding: 10px;
  border-left: 4px solid #ff5252;
  margin-bottom: 15px;
  border-radius: 4px;
}
  </style>
</head>
<body>
<div class="dashboard">
     <!-- Sidebar -->
    <div class="sidebar">
      <h2>Connecta</h2>
      <a href="student_dashboard.php">Dashboard</a>
      <a href="student_profile.php">Profile</a>
      <a href="student_courses.php" >My Courses</a>
      <a href="report_issue.php"class="active">Report Issue</a>
      <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>

  <!-- Main Content -->
  <main class="main-content">
    <header class="topbar">
      <h1>Report Issue</h1>
      <div class="topbar-right">
        <div class="icon-wrapper" id="bell-icon">
          <i data-feather="bell"></i>
          <span class="badge"><?= $notifications->num_rows ?></span>
          <div class="dropdown notification-dropdown" id="notification-dropdown">
            <p><strong>Notifications</strong></p>
            <ul>
              <?php if ($notifications->num_rows > 0): ?>
                <?php while ($notif = $notifications->fetch_assoc()): ?>
                  <li><?= htmlspecialchars($notif['message']) ?></li>
                <?php endwhile; ?>
              <?php else: ?>
                <li>No new notifications</li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </div>
    </header>

    <section class="grid">
      <div class="report-card">
        <?php 
          if ($success) echo "<p class='success'>$success</p>";
          if ($error) echo "<p class='error'>$error</p>";
        ?>
        <h3>Submit a New Issue</h3>
        <form method="POST" enctype="multipart/form-data">
          <label for="issue_type">Issue Type</label>
          <select name="issue_type" id="issue_type" required>
            <option value="">-- Select Issue Type --</option>
            <option value="Technical Problem">Technical Problem</option>
            <option value="Login/Access Issue">Login/Access Issue</option>
            <option value="Course Material">Course Material</option>
            <option value="Payment Problem">Payment Problem</option>
            <option value="Other">Other</option>
          </select>

          <label for="description">Description</label>
          <textarea name="description" id="description" placeholder="Describe the issue..." required></textarea>

          <label for="screenshot">Upload Screenshot (optional)</label>
          <input type="file" name="screenshot" id="screenshot" accept="image/*">

          <button type="submit" class="submit-btn">Submit Issue</button>
        </form>
      </div>
    </section>
  </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  feather.replace();
});
</script>
</body>
</html>
