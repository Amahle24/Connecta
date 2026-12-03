<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Connecta – Course View</title>
  <link rel="stylesheet" href="dashboard.css"> <!-- optional -->
  <style>
/* Reset and base styles */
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
  font-size: 20px;
  color: orange;
}

.sidebar a {
  display: block;
  padding: 12px;
  color: white;
  text-decoration: none;
  margin: 2px 0;
  transition: background 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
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
  margin-left: 100px;
  padding: 60px;
  flex: 1;
  overflow-y: auto;
}

.main-content h1 {
  font-size: 2rem;
  font-weight: 600;
  margin-bottom: 0.2rem;
}

.status {
  font-size: 0.95rem;
  color: #6b7280;
  margin-bottom: 1rem;
}

.course-image {
  width: 100%;
  max-width: 600px;
  height: auto;
  margin: 1rem 0;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.description {
  font-size: 1rem;
  margin-bottom: 1rem;
  color: #555;
}

.progress-wrapper {
  margin-bottom: 2rem;
}

.progress-label {
  font-size: 1rem;
  font-weight: 500;
  color: #f59e0b;
  margin-bottom: 0.3rem;
}

.progress-bar {
  background-color: #e5e7eb;
  border-radius: 5px;
  height: 10px;
  width: 100%;
  max-width: 600px;
  overflow: hidden;
}

.progress-fill {
  background-color: #8b5cf6;
  height: 100%;
  border-radius: 5px;
}

/* Module cards */
.module-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  margin-bottom: 2rem;
}

.module-card {
  background-color: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1rem;
}

.module-header {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-bottom: 0.5rem;
}

.module-icon {
  font-size: 1.2rem;
  color: #8b5cf6;
}

.module-card h4 {
  margin: 0;
  font-size: 1.1rem;
  font-weight: 600;
}

.module-card p {
  font-size: 0.95rem;
  color: #444;
  margin-bottom: 0.5rem;
}

.locked-btn {
  background-color: #e5e7eb;
  color: #6b7280;
  border: none;
  padding: 0.4rem 0.8rem;
  border-radius: 6px;
  font-size: 0.85rem;
  cursor: not-allowed;
}

/* Quiz section */
.quiz-section {
  background-color: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1rem;
  margin-bottom: 2rem;
}

.start-quiz-btn {
  background-color: #facc15;
  color: #111827;
  padding: 0.6rem 1rem;
  border: none;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
  display: inline-block;
}

.start-quiz-btn:hover {
  background-color: #fbbf24;
}

/* Certificate button */
.certificate-btn {
  background-color: #8b5cf6;
  color: #fff;
  padding: 0.8rem 1.2rem;
  border: none;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  display: inline-block;
  font-size: 1rem;
}

.certificate-btn:hover {
  background-color: #7c3aed;
}

 /*------------------------------------------------------------------------------------------------------------------------ */
/*
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background-color: #f4f6f8;
}

.container {
  display: flex;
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
  font-size: 20px;
  color: orange;
}

.sidebar a {
  display: block;
  padding: 12px;
  color: white;
  text-decoration: none;
  margin: 2px 0;
  transition: background 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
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
  margin-left: 200px;
  padding: 30px;
  flex: 1;
  overflow-y: auto;
}

.main-content h2 {
  font-size: 28px;
  margin-bottom: 10px;
  color: #333;
}

.main-content img {
  width: 100%;
  max-width: 600px;
  height: auto;
  margin: 20px 0;
  border-radius: 8px;
}

.main-content p {
  font-size: 16px;
  color: #555;
  margin-bottom: 10px;
}

.main-content strong {
  color: #333;
}


.main-content p strong + span {
  display: inline-block;
  background: orange;
  color: white;
  padding: 5px 10px;
  border-radius: 20px;
  font-weight: bold;
  margin-left: 10px;
}


.main-content h3 {
  margin-top: 30px;
  font-size: 22px;
  color: #222;
}

.main-content .course-block {
  border: 1px solid #ddd;
  padding: 15px;
  margin-bottom: 20px;
  border-radius: 6px;
  background-color: #fff;
}

.course-block h4 {
  margin: 0 0 10px;
  font-size: 18px;
  color: #333;
}

.course-block p {
  margin: 0 0 10px;
  color: #666;
}

.course-block a {
  background: yellow;
  padding: 10px 15px;
  display: inline-block;
  color: black;
  font-weight: bold;
  text-decoration: none;
  border-radius: 4px;
}


.main-content .certificate-btn {
  background: purple;
  color: white;
  padding: 12px 20px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: bold;
  display: inline-block;
  margin-top: 20px;
}*/
  </style>
</head>
<body>
<div class="container">
  <div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
      <h2>Connecta</h2>
      <a href="student_dashboard.php">Dashboard</a>
      <a href="#">Profile</a>
      <a href="student_courses.php" class="active">My Courses</a>
      <a href="report_issue.php">Report Issue</a>
      <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>
  <div class="main-content">
    

<?php
include 'db.php';

$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['role'] ?? null;
$course_id = $_GET['id'] ?? null;

if (!$user_id || $user_role !== 'student' || !$course_id) {
  header("Location: student_dashboard.php?error=missing_info");
  exit;
}

// Get course details
$stmt = $conn->prepare("SELECT c.title, c.description, c.featured_image, u.first_name AS instructor_name 
                        FROM courses c 
                        JOIN users u ON c.instructor_id = u.user_id
                        WHERE c.id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

if (!$course) {
  echo "<p>Course not found.</p>";
  exit;
}

// Get student progress
$pstmt = $conn->prepare("SELECT progress, completed FROM enrollments WHERE student_id = ? AND course_id = ?");
$pstmt->bind_param("ii", $user_id, $course_id);
$pstmt->execute();
$progress = $pstmt->get_result()->fetch_assoc();
?>

<div class="main-content">
  <h1><?= htmlspecialchars($course['title']) ?></h1>
  <p class="status">Course in Progress</p>

  <img src="<?= !empty($course['featured_image']) ? 'uploads/instructors/' . htmlspecialchars($course['featured_image']) : 'uploads/default_course.jpg' ?>" alt="Course Image" class="course-image">

  <p class="description"><?= htmlspecialchars($course['description']) ?></p>
  <p><strong>Instructor:</strong> <?= htmlspecialchars($course['instructor_name']) ?></p>

  <div class="progress-wrapper">
    <p class="progress-label"><?= $progress['progress'] ?>% completed</p>
    <div class="progress-bar">
      <div class="progress-fill" style="width:<?= $progress['progress'] ?>%"></div>
    </div>
  </div>

  <h3>Course Content</h3>
  <div class="module-list">
    <?php
    $tstmt = $conn->prepare("SELECT id, title, description FROM topics WHERE course_id = ?");
    $tstmt->bind_param("i", $course_id);
    $tstmt->execute();
    $topics = $tstmt->get_result();

    while ($topic = $topics->fetch_assoc()) {
      echo "<div class='module-card'>";
      echo "<div class='module-header'>";
      echo "<span class='module-icon'>🔒</span>";
      echo "<h4>" . htmlspecialchars($topic['title']) . "</h4>";
      echo "</div>";
      echo "<p>" . htmlspecialchars($topic['description']) . "</p>";
      echo "<button class='locked-btn'>Locked</button>";
      echo "<a href='student_quiz.php?topic_id=" . $topic['id'] . "' class='start-quiz-btn'>Start Quiz</a>";
      echo "</div>";
    }
    ?>
  </div>

  <div class="quiz-section">
    <div class="module-header">
  <?php if ($progress['completed']): ?>
    <a href="certificate.php?course_id=<?= $course_id ?>" class="certificate-btn">Download Certificate</a>
  <?php endif; ?>
</div>
</div> <!-- end container -->

</body>
</html>