<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Connecta – Quiz</title>
  <link rel="stylesheet" href="dashboard.css"> <!-- optional -->
  <style>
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
    margin-left: 200px;
    padding: 30px;
    flex: 1;
    overflow-y: auto;
    }
    form {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      max-width: 700px;
      margin: auto;
    }
    form div {
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin: 5px 0;
    }
    button[type="submit"] {
      background-color: #27ae60;
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }
  </style>
</head>
<body>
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
$student_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['role'] ?? null;
$topic_id = $_GET['topic_id'] ?? null;

if (!$student_id || $user_role !== 'student' || !$topic_id) {
  die("Missing student or topic info.");
}

$stmt = $conn->prepare("SELECT id, question_text, question_description, question_type FROM quizzes WHERE topic_id = ?");
$stmt->bind_param("i", $topic_id);
$stmt->execute();
$questions = $stmt->get_result();

echo "<form method='POST' action='student_submit_quiz.php'>";
echo "<input type='hidden' name='topic_id' value='$topic_id'>";

while ($q = $questions->fetch_assoc()) {
  echo "<div>";
  echo "<p><strong>" . htmlspecialchars($q['question_text']) . "</strong></p>";
  echo "<p>" . htmlspecialchars($q['question_description']) . "</p>";

  if ($q['question_type'] === 'TrueFalse') {
    echo "<label><input type='radio' name='answers[" . $q['id'] . "]' value='True' required> True</label><br>";
    echo "<label><input type='radio' name='answers[" . $q['id'] . "]' value='False' required> False</label><br>";
  } else {
    foreach (['A', 'B', 'C', 'D'] as $opt) {
      echo "<label><input type='radio' name='answers[" . $q['id'] . "]' value='$opt' required> $opt</label><br>";
    }
  }

  echo "</div><hr>";
}

echo "<button type='submit'>Submit Quiz</button>";
echo "</form>";
?>

  </div> <!-- end main-content -->
</div> <!-- end container -->
</body>
</html>