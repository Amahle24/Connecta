<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'instructor') {
  echo "Instructor not logged in.";
  exit;
}

$instructor_id = $_SESSION['user_id']; // ✅ This is the fix

$stmt = $conn->prepare("SELECT id, title, description, course_type, amount, featured_image FROM courses WHERE instructor_id = ? AND status = 'published'");
if (!$stmt) {
  die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $instructor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Connecta – Instructor Dashboard</title>
  <link rel="stylesheet" href="dashbard_instructor.css"> <!-- Optional external CSS -->
  <style>
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background-color: #f4f6f8;
}

/* Layout */
.container {
  display: flex;
  min-height: 100vh;
  font-family: 'Segoe UI', sans-serif;
  background-color: #f9f9fc;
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
    margin-left: 100px;
    padding: 20px;
}

/* Headings */
.main-content h1 {
  margin-left: 120px;
  font-size: 2rem;
  margin-bottom: 1rem;
  color: #333;
}

.main-content h2 {
  font-size: 1.5rem;
  margin-top: 2rem;
  margin-bottom: 1rem;
  color: #444;
}

/* Stats */
.main-content p {
  font-size: 1rem;
  margin: 0.5rem 0;
  color: #555;
}

/* Course Grid */
.course-grid {
  
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 1.5rem;
  margin-top: 1rem;
}

/* Course Card */
.course-card {
  background-color: #fff;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  overflow: hidden;
  transition: transform 0.2s ease;
}

.course-card:hover {
  transform: translateY(-4px);
}

/* Image */
.course-card img {
  width: 100%;
  height: 160px;
  object-fit: cover;
  border-bottom: 1px solid #eee;
}

.no-image {
  height: 160px;
  background-color: #f0f0f0;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #999;
  font-size: 0.9rem;
}

/* Course Content */
.course-content {
  padding: 1rem;
}

.course-content h3 {
  font-size: 1.2rem;
  margin-bottom: 0.5rem;
  color: #222;
}

.course-content p {
  font-size: 0.95rem;
  margin: 0.3rem 0;
  color: #555;
}

/* Actions */
.actions {
  margin-top: 1rem;
  display: flex;
  justify-content: space-between;
}
.stats {
  margin-left:130px;
  display: flex;
  gap: 2rem;
  margin-bottom: 2rem;
}

.stat-box {
  background-color: #fff;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 1rem 1.5rem;
  box-shadow: 0 2px 4px rgba(0,0,0,0.05);
  flex: 1;
  text-align: center;
}

.stat-box h2 {
  font-size: 1.2rem;
  color: #0078d4;
  margin-bottom: 0.5rem;
}

.stat-box p {
  font-size: 1.5rem;
  font-weight: bold;
  color: #333;
}

.actions a {
  text-decoration: none;
  font-size: 0.9rem;
  padding: 0.4rem 0.8rem;
  border-radius: 4px;
  background-color: #0078d4;
  color: #fff;
  transition: background-color 0.2s ease;
}

.actions a:hover {
  background-color: #005fa3;
}

.actions .delete {
  background-color: #d83b01;
}

.actions .delete:hover {
  background-color: #a52800;
}
  </style>
</head>
<body>
  <div class="container">

    <div class="sidebar">
        <h2>Connecta</h2>
        <a href="dashboard_instructor.php"class="active">Dashboard</a>
        <a href="edit_instructor_profile.php">Profile</a>
        <a href="view_course.php">My courses</a>
        <a href="earnings.php">Earnings</a>
        <a href="sec_header.php">Upload Material</a>
        <a href="instructor_messages.php">Student feedbacks</a>
        <a href="instructor_report.php">Report</a>
        <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <h1>Instructor Dashboard</h1>

 <?php
// Total courses
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM courses WHERE instructor_id = ?");
$stmt->bind_param("i", $instructor_id);
$stmt->execute();
$total_courses = $stmt->get_result()->fetch_assoc()['total'];

// Total students
$stmt = $conn->prepare("SELECT COUNT(DISTINCT student_id) AS total FROM enrollments WHERE course_id IN (SELECT id FROM courses WHERE instructor_id = ?)");
$stmt->bind_param("i", $instructor_id);
$stmt->execute();
$total_students = $stmt->get_result()->fetch_assoc()['total'];

// Revenue
$stmt = $conn->prepare("SELECT SUM(amount) AS revenue FROM payments WHERE instructor_id = ?");
$stmt->bind_param("i", $instructor_id);
$stmt->execute();
$revenue = $stmt->get_result()->fetch_assoc()['revenue'] ?? 0;
?>
<div class="stats">
  <div class="stat-box">
    <h2>Total Courses</h2>
    <p><?php echo $total_courses; ?></p>
  </div>

  <div class="stat-box">
    <h2>Total Students</h2>
    <p><?php echo $total_students; ?></p>
  </div>

  <div class="stat-box">
    <h2>Total Revenue</h2>
    <p>R<?php echo number_format($revenue ?? 0, 2); ?></p>
  </div>
</div>

<div class="main-content">
  <h2>My Courses</h2>
  <div class="course-grid">
    <?php
    while ($course = $result->fetch_assoc()) {
      echo "<div class='course-card'>";
if (!empty($course['featured_image']) && file_exists("connecta/uploads/instructors/" . $course['featured_image'])) {
  echo "<img src='connecta/uploads/instructors/" . htmlspecialchars($course['featured_image']) . "' alt='Featured Image'>";
} else {
  echo "<img src='uploads/default_course.jpg' alt='Default Image'>";
}

      echo "<div class='course-content'>";
      echo "<h3>" . htmlspecialchars($course['title']) . "</h3>";
      echo "<p><strong>Instructor:</strong> " . htmlspecialchars($_SESSION['first_name'] ?? 'Unknown') . "</p>";
      echo "<p>" . htmlspecialchars($course['description']) . "</p>";

      if ($course['course_type'] === 'free') {
        echo "<p><strong>Type:</strong> Free</p>";
      } else {
        echo "<p><strong>Price:</strong> R" . htmlspecialchars($course['amount']) . "</p>";
      }

      echo "<div class='actions'>";
      echo "<a href='edit_course.php?id=" . $course['id'] . "'>Edit</a>";
      echo "<a href='delete_course.php?id=" . $course['id'] . "' class='delete'>Delete</a>";
      echo "</div>";

      echo "</div></div>";
    }
    ?>
  </div>
</div>
    </div>
  </div>
</body>
</html>