<?php
include 'db.php';
session_start();

// Simulated logged-in student
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['role'] ?? null;
$first_name = $_SESSION['first_name'] ?? 'Student';

if (!$user_id || $user_role !== 'student') {
  header("Location: login.php");
  exit;
}


$notif_sql = "SELECT * FROM notifications WHERE student_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($notif_sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$notifications = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="student_dashboard.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>
<div class="dashboard">
     <!-- Sidebar -->
    <div class="sidebar">
      <h2>Connecta</h2>
      <a href="student_dashboard.php"class="active">Dashboard</a>
      <a href="student_profile.php">Profile</a>
      <a href="student_courses.php" >My Courses</a>
      <a href="report_issue.php">Report Issue</a>
      <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>

  <!-- Main Content -->
  <main class="main-content">
    <header class="topbar">
      <h1>Dashboard</h1>
      <div class="topbar-right">
        <!-- Search Bar -->
        <div class="search-bar">
          <i data-feather="search"></i>
          <input type="text" placeholder="Search...">
        </div>
<?php
$student_id = $_SESSION['user_id'] ?? null;

$badge_stmt = $conn->prepare("SELECT COUNT(*) AS unread_count FROM student_notifications WHERE student_id = ? AND is_read = FALSE");
$badge_stmt->bind_param("i", $student_id);
$badge_stmt->execute();
$badge_result = $badge_stmt->get_result()->fetch_assoc();
$unread_count = $badge_result['unread_count'] ?? 0;
?>

<a href="student_messages.php">
  📬 Messages <?php if ($unread_count > 0): ?><span class="badge"><?= $unread_count ?></span><?php endif; ?>
</a>
        <!-- Notification and Settings Icons -->
        <div class="icons">
          <!-- Notifications -->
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

          <!-- Settings -->
          <div class="icon-wrapper" id="settings-icon">
            <i data-feather="settings"></i>
            <div class="dropdown settings-dropdown" id="settings-dropdown">
              <ul>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </header>

    <section class="grid">
      <!-- Google Calendar Embed -->
      <div class="card calendar-card">
        <h3>My Google Calendar</h3>
        <iframe
          src="https://calendar.google.com/calendar/embed?src=yourcalendarid@group.calendar.google.com&ctz=Africa%2FJohannesburg"
          style="border:0"
          width="100%"
          height="600"
          frameborder="0"
          scrolling="no">
        </iframe>
      </div>
    </section>
  </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  feather.replace();

  // Toggle notification dropdown
  document.getElementById('bell-icon').addEventListener('click', () => {
    document.getElementById('notification-dropdown').classList.toggle('show');
  });

  // Toggle settings dropdown
  document.getElementById('settings-icon').addEventListener('click', () => {
    document.getElementById('settings-dropdown').classList.toggle('show');
  });

  // Close dropdowns when clicking outside
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.icon-wrapper')) {
      document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('show'));
    }
  });
});
</script>
</body>
</html>
