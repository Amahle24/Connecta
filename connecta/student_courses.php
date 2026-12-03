<style>
html {
  scroll-behavior: smooth;
}
/* Reset and base styles */
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background-color: #f4f6f8;
  color: #333;
}

.container {
  display: flex;
  min-height: 100vh;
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
/* Main content */
.main-content {
  margin-left: 250px;
  padding: 20px;
  flex: 1;
  display: flex;
  flex-direction: column;
  overflow-y: auto;
}

.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.dashboard-header h2 {
  font-size: 1.8rem;
  font-weight: 600;
}

.btn.primary {
  background-color: #ffffff;
  color: #2563eb;
  border: 1px solid #2563eb;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
  transition: background 0.2s ease;
}

.btn.primary:hover {
  background-color: #2563eb;
  color: #fff;
}

/* Course section */
.course-section h3 {
  font-size: 1.4rem;
  margin-bottom: 1rem;
}

.course-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 1.5rem;
}

.course-card {
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.course-image img {
  width: 100%;
  height: 160px;
  object-fit: cover;
  border-bottom: 1px solid #eee;
}

.course-details {
  padding: 1rem;
  flex: 1;
  display: flex;
  flex-direction: column;
}

.course-details h4 {
  font-size: 1.2rem;
  margin-bottom: 0.5rem;
}

.course-details .instructor {
  font-size: 0.95rem;
  color: #555;
  margin-bottom: 0.5rem;
}

.course-details .description {
  font-size: 0.95rem;
  color: #666;
  margin-bottom: 1rem;
}

/* Progress bar */
.progress-wrapper {
  margin-bottom: 1rem;
}

.progress-wrapper label {
  font-size: 0.85rem;
  color: #444;
}

.progress-bar {
  background-color: #e5e7eb;
  border-radius: 5px;
  height: 10px;
  margin: 0.3rem 0;
  overflow: hidden;
}

.progress-fill {
  background-color: #27ae60;
  height: 100%;
  border-radius: 5px;
}

/* Action buttons */
.course-actions {
  margin-top: auto;
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
}

.btn.continue {
  background-color: #2563eb;
  color: #fff;
  padding: 0.4rem 0.8rem;
  border-radius: 4px;
  text-decoration: none;
  font-size: 0.9rem;
}

.btn.continue:hover {
  background-color: #1e40af;
}

.btn.download {
  background-color: #fff;
  color: #2563eb;
  border: 1px solid #2563eb;
  padding: 0.4rem 0.8rem;
  border-radius: 4px;
  text-decoration: none;
  font-size: 0.9rem;
}

.btn.download:hover {
  background-color: #2563eb;
  color: #fff;
}

/* Empty state */
.empty-state {
  background-color: #fff;
  padding: 2rem;
  border-radius: 8px;
  text-align: center;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.empty-state p {
  font-size: 1rem;
  margin-bottom: 1rem;
}

.btn.secondary {
  background-color: #2563eb;
  color: #fff;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
}
</style>
<?php
session_start();
include 'db.php';

// Ensure student is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
  echo "⛔ Access denied.";
  exit;
}
$first_name = $_SESSION['first_name'] ?? 'Student';

$user_id = $_SESSION['user_id'];

// ✅ Prepare query to fetch enrolled courses
$stmt = $conn->prepare("
  SELECT c.id, c.title, c.featured_image, c.description, u.first_name AS instructor_name, e.progress, e.completed
  FROM enrollments e
  JOIN courses c ON e.course_id = c.id
  JOIN users u ON c.instructor_id = u.user_id
  WHERE e.student_id = ?
");

if (!$stmt) {
  die("Query error: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result(); // ✅ This is what defines $result
?>

<!DOCTYPE html>
<html>
<head>
  <title>Connecta Dashboard</title>
  <link rel="stylesheet" href="style.css"> <!-- Optional external CSS -->
  <style>
    /* Paste the CSS I gave you earlier here if not using external file */
  </style>
</head>
<body>
  <div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
      <h2>Connecta</h2>
      <a href="student_dashboard.php">Dashboard</a>
      <a href="student_profile.php">Profile</a>
      <a href="student_courses.php"class="active" >My Courses</a>
      <a href="report_issue.php">Report Issue</a>
      <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>

    <!-- Main Content -->
 <div class="main-content">
  <header class="dashboard-header">
    <div class="welcome">
      <h2>Welcome back, <?= htmlspecialchars($first_name) ?> 👋</h2>
      <p class="subtext">Here are the courses you're currently enrolled in.</p>
    </div>
    <a href="index.php#courses" class="btn primary">🎓 Browse More Courses</a>
  </header>
<?php
$student_id = $_SESSION['user_id'];
$pending = $conn->query("
  SELECT p.*, c.title 
  FROM payment_proofs p
  JOIN courses c ON p.course_id = c.id
  WHERE p.student_id = $student_id AND p.status = 'pending'
");

while ($p = $pending->fetch_assoc()) {
  echo "<div class='pending-payment'>";
  echo "<p>🕒 Your payment for <strong>" . htmlspecialchars($p['title']) . "</strong> is under review.</p>";
  echo "<p>Submitted on: " . htmlspecialchars($p['submitted_at']) . "</p>";
  echo "</div>";
}
?>
  <section class="course-section">
    <h3 class="section-title">My Enrolled Courses</h3>

    <?php if ($result->num_rows === 0): ?>
      <div class="empty-state">
        <p>You haven’t enrolled in any courses yet.</p>
        <a href="index.php#courses" class="btn secondary">Explore Courses</a>
      </div>
    <?php else: ?>
      <div class="course-grid">
        <?php while ($course = $result->fetch_assoc()):
          $image_path = !empty($course['featured_image']) 
            ? 'uploads/instructors/' . $course['featured_image'] 
            : 'uploads/default_course.jpg';
        ?>
          <div class="course-card">
            <div class="course-image">
              <img src="<?= htmlspecialchars($image_path) ?>" alt="Course Image">
            </div>

            <div class="course-details">
              <h4 class="course-title"><?= htmlspecialchars($course['title']) ?></h4>
              <p class="instructor">Instructor: <?= htmlspecialchars($course['instructor_name']) ?></p>
              <p class="description"><?= htmlspecialchars($course['description']) ?></p>

              <div class="progress-wrapper">
                <label>Progress</label>
                <div class="progress-bar">
                  <div class="progress-fill" style="width:<?= $course['progress'] ?>%"></div>
                </div>
                <span><?= $course['progress'] ?>% completed</span>
              </div>

              <div class="course-actions">
                <a href="student_view_course.php?id=<?= $course['id'] ?>" class="btn continue">Continue Learning</a>
                <?php if ($course['completed']): ?>
                  <a href="certificate.php?course_id=<?= $course['id'] ?>" class="btn download">Download Certificate</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </section>
</div>
  </div>

</body>
</html>