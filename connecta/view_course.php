<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'instructor') {
  echo "Instructor not logged in.";
  exit;
}

$instructor_id = $_SESSION['user_id'];

// Fetch published courses
$stmt = $conn->prepare("SELECT id, title, description, course_type, amount, featured_image FROM courses WHERE instructor_id = ? AND status = 'published'");
$stmt->bind_param("i", $instructor_id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch course status summary
$statusStmt = $conn->prepare("SELECT id, title, status FROM courses WHERE instructor_id = ?");
$statusStmt->bind_param("i", $instructor_id);
$statusStmt->execute();
$statusResult = $statusStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Connecta Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f8;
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
      margin-left: 240px;
      padding: 2rem;
      background-color: #f9fafb;
    }

    .main-content h2 {
      font-size: 1.8rem;
      margin-bottom: 1.5rem;
      color: #2c3e50;
    }

    .course-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1.5rem;
    }

    .course-card {
      background-color: #ffffff;
      border: 1px solid #e1e4e8;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.04);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .course-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }

    .course-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      display: block;
    }

    .course-content {
      padding: 1rem;
    }

    .course-content h3 {
      font-size: 1.2rem;
      margin: 0 0 0.5rem;
      color: #34495e;
    }

    .course-content p {
      margin: 0.3rem 0;
      font-size: 0.95rem;
      color: #555;
    }

    .actions {
      margin-top: 1rem;
      display: flex;
      justify-content: flex-end;
      gap: 0.75rem;
    }

    .actions a {
      text-decoration: none;
      font-size: 0.85rem;
      padding: 0.4rem 0.8rem;
      border-radius: 4px;
      transition: background-color 0.2s ease;
    }

    .actions a:first-child {
      background-color: #f87204ff;
      color: #fff;
    }

    .actions a.delete {
      background-color: #070707ff;
      color: #fff;
    }

    .course-status {
      margin-top: 3rem;
      padding: 1.5rem;
      background-color: #ffffff;
      border: 1px solid #e1e4e8;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }

    .course-status h3 {
      margin-bottom: 1rem;
      font-size: 1.4rem;
      color: #2c3e50;
    }

    .status-card {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.75rem 1rem;
      border-bottom: 1px solid #eee;
    }

    .status-card:last-child {
      border-bottom: none;
    }

    .status-card .title {
      font-weight: 600;
      color: #34495e;
    }

    .status-card .status {
      font-size: 0.9rem;
      color: #27ae60;
    }

    .status-card .view-btn {
      background-color: #fd8b09ff;
      color: #fff;
      padding: 0.3rem 0.6rem;
      border-radius: 4px;
      text-decoration: none;
      font-size: 0.85rem;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h2>Connecta</h2>
  <a href="dashboard_instructor.php">Dashboard</a>
  <a href="edit_instructor_profile.php">Profile</a>
  <a href="view_course.php" class="active">My courses</a>
  <a href="earnings.php">Earnings</a>
  <a href="sec_header.php">Upload Material</a>
  <a href="#">Student feedbacks</a>
  <a href="instructor_report.php">Report</a>
  <button class="logout" onclick="window.location.href='index.php'">Logout</button>
</div>

<div class="main-content">
  <h2>My Courses</h2>
  <div class="course-grid">
    <?php
    if ($result->num_rows === 0) {
      echo "<p>No published courses found.</p>";
    }
    while ($course = $result->fetch_assoc()) {
      echo "<div class='course-card'>";
      $imagePath = "connecta/uploads/instructors/" . $course['featured_image'];
      if (!empty($course['featured_image']) && file_exists($imagePath)) {
        echo "<img src='" . htmlspecialchars($imagePath) . "' alt='Featured Image'>";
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

  <div class="course-status">
    <h3>Course Status</h3>
    <?php
    while ($row = $statusResult->fetch_assoc()) {
      echo "<div class='status-card'>";
      echo "<div class='title'>" . htmlspecialchars($row['title']) . "</div>";
      echo "<div class='status'>" . htmlspecialchars(ucfirst($row['status'])) . "</div>";
      echo "<a href='view_course.php?id=" . $row['id'] . "' class='view-btn'>View Course</a>";
      echo "</div>";
    }
    ?>
  </div>
</div>

</body>
</html>