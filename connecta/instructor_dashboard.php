<?php

include 'db.php';

$instructor_id = ($_SESSION['role'] === 'instructor') ? $_SESSION['user_id'] : null;
if (!$instructor_id) {
  die("Instructor not logged in.");
}


$stmt = $conn->prepare("SELECT c.id, c.title, c.status, f.reason 
                        FROM courses c 
                        LEFT JOIN course_feedback f ON c.id = f.course_id 
                        WHERE c.instructor_id = ?");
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
  <title>Instructor Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f8;
      display: flex;
    }

    .main-content {
      flex: 1;
      padding: 40px;
    }

    .main-content h2 {
      margin-bottom: 30px;
      color: #222;
    }

    .course-card {
      background-color: #fff;
      border-left: 6px solid #ffa500;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      max-width: 600px;
    }

    .course-card h3 {
      margin-top: 0;
      font-size: 20px;
      color: #444;
    }

    .course-card p {
      margin: 8px 0;
      font-size: 14px;
      color: #555;
    }

    .course-card strong {
      color: #000;
    }

    .course-card a {
      display: inline-block;
      margin-top: 10px;
      margin-right: 10px;
      padding: 8px 12px;
      background-color: #ffa500;
      color: white;
      text-decoration: none;
      border-radius: 4px;
      font-weight: bold;
      font-size: 14px;
    }

    .course-card a:hover {
      background-color: #e69500;
    }

    .course-card .rejected {
      color: #d9534f;
      font-weight: bold;
    }
  </style>
</head>
<body>


<div class="main-content">
  <h2>Course status</h2>
  <?php
  while ($course = $result->fetch_assoc()) {
    echo "<div class='course-card'>";
    echo "<h3>" . htmlspecialchars($course['title']) . "</h3>";
    echo "<p>Status: <strong>" . ucfirst($course['status']) . "</strong></p>";

    if ($course['status'] === 'rejected') {
      echo "<p class='rejected'>Reason for rejection: " . htmlspecialchars($course['reason']) . "</p>";
      echo "<a href='edit_course.php?id=" . $course['id'] . "'>Edit & Resubmit</a>";
    }

    if ($course['status'] === 'draft') {
      echo "<a href='edit_course.php?id=" . $course['id'] . "'>Continue Editing</a>";
    }

    if ($course['status'] === 'published') {
      echo "<a href='view_course.php?id=" . $course['id'] . "'>View Course</a>";
    }

    echo "</div>";
  }
  ?>
</div>

</body>
</html>