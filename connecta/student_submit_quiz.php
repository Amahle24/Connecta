<!DOCTYPE html>
<html>
<head>
  <title>Connecta – Quiz Results</title>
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
      padding: 20px;
    }
    .result-box {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      max-width: 600px;
      margin: auto;
      text-align: center;
    }
    .result-box h2 {
      color: #2c3e50;
    }
    .result-box p {
      font-size: 18px;
      margin: 10px 0;
    }
    .result-box a {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 24px;
      background-color: #8e44ad;
      color: white;
      text-decoration: none;
      border-radius: 4px;
      font-weight: bold;
    }
    .review-form {
  background-color: #f9fafb;
  border: 1px solid #e5e7eb;
  padding: 1rem;
  border-radius: 8px;
  max-width: 600px;
  margin-top: 2rem;
}

.review-form label {
  display: block;
  margin-top: 1rem;
  font-weight: 500;
}

.review-form select,
.review-form textarea {
  width: 100%;
  padding: 0.5rem;
  margin-top: 0.3rem;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 1rem;
}

.review-form button {
  margin-top: 1rem;
  background-color: #8b5cf6;
  color: #fff;
  border: none;
  padding: 0.6rem 1.2rem;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
}
  </style>
</head>
<body>
<div class="container">
    <div class="sidebar">
      <h2>Connecta</h2>
      <a href="student_dashboard.php">Dashboard</a>
      <a href="#">Profile</a>
      <a href="student_courses.php" class="active">My Courses</a>
      <a href="report_issue.php">Report Issue</a>
      <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>
<div class="main-content">
  <div class="result-box">
<div class="main-content">
  <div class="result-box">
    
<?php
session_start();
include 'db.php';

$student_id = $_SESSION['user_id'] ?? null;
$topic_id = $_POST['topic_id'] ?? null;
$answers = $_POST['answers'] ?? [];

if (!$student_id || !$topic_id || empty($answers)) {
  die("Missing data.");
}

// Fetch correct answers
$stmt = $conn->prepare("SELECT id, correct_answer FROM quizzes WHERE topic_id = ?");
$stmt->bind_param("i", $topic_id);
$stmt->execute();
$results = $stmt->get_result();

$total = 0;
$correct = 0;

while ($row = $results->fetch_assoc()) {
  $qid = $row['id'];
  $correct_answer = trim(strtolower($row['correct_answer']));
  $student_answer = trim(strtolower($answers[$qid] ?? ''));

  if ($student_answer === $correct_answer) {
    $correct++;
  }

  $total++;
}

// Calculate score
$score = ($total > 0) ? round(($correct / $total) * 100) : 0;

// Get course ID from topic
$course_stmt = $conn->prepare("SELECT course_id FROM topics WHERE id = ?");
$course_stmt->bind_param("i", $topic_id);
$course_stmt->execute();
$course_result = $course_stmt->get_result();
$course = $course_result->fetch_assoc();
$course_id = $course['course_id'] ?? null;

$_SESSION['course_id'] = $course_id;

// ✅ Update progress in enrollments
if ($course_id) {
  // Count total topics in the course
  $total_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM topics WHERE course_id = ?");
  $total_stmt->bind_param("i", $course_id);
  $total_stmt->execute();
  $total_result = $total_stmt->get_result()->fetch_assoc();
  $total_topics = $total_result['total'];

  // Get current progress
  $progress_stmt = $conn->prepare("SELECT progress FROM enrollments WHERE student_id = ? AND course_id = ?");
  $progress_stmt->bind_param("ii", $student_id, $course_id);
  $progress_stmt->execute();
  $progress_result = $progress_stmt->get_result()->fetch_assoc();
  $current_progress = $progress_result['progress'] ?? 0;

  // Calculate new progress
  $increment = ($total_topics > 0) ? round(100 / $total_topics) : 0;
  $new_progress = min(100, $current_progress + $increment);
  $completed_flag = ($new_progress === 100) ? 1 : 0;

  // Update enrollments
  $update_stmt = $conn->prepare("UPDATE enrollments SET progress = ?, completed = ? WHERE student_id = ? AND course_id = ?");
  $update_stmt->bind_param("iiii", $new_progress, $completed_flag, $student_id, $course_id);
  $update_stmt->execute();
}

// Check if this is the final topic
$final_stmt = $conn->prepare("SELECT MAX(id) AS last_topic FROM topics WHERE course_id = ?");
$final_stmt->bind_param("i", $course_id);
$final_stmt->execute();
$final_result = $final_stmt->get_result()->fetch_assoc();
$is_final_topic = ($topic_id == $final_result['last_topic']);

// Find next topic (if any)
$next_stmt = $conn->prepare("SELECT id FROM topics WHERE course_id = ? AND id > ? ORDER BY id ASC LIMIT 1");
$next_stmt->bind_param("ii", $course_id, $topic_id);
$next_stmt->execute();
$next_result = $next_stmt->get_result();
$next_topic = $next_result->fetch_assoc();
?>

<h2>Quiz Submitted</h2>
<p>You scored <?= $score ?>% (<?= $correct ?> out of <?= $total ?> correct).</p>

<?php if ($score >= 50 && $course_id): ?>
  <p>✅ You passed!</p>

  <?php if ($is_final_topic): ?>
    <h3>Share Your Feedback</h3>
    <form method="POST" action="submit_review.php" class="review-form">
      <input type="hidden" name="course_id" value="<?= $course_id ?>">
      <label for="rating">Rating:</label>
      <select name="rating" required>
        <option value="">Select</option>
        <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
        <option value="4">⭐⭐⭐⭐ Great</option>
        <option value="3">⭐⭐⭐ Good</option>
        <option value="2">⭐⭐ Fair</option>
        <option value="1">⭐ Poor</option>
      </select>

      <label for="comment">Your Review:</label>
      <textarea name="comment" rows="4" placeholder="What did you think of this course?" required></textarea>

      <button type="submit">Submit Review</button>
    </form>

    <a href="certificate.php?course_id=<?= $course_id ?>" target="_blank">Preview Certificate</a>
    <a href="generate_certificate.php" target="_blank" class="download-btn">Download PDF</a>

  <?php else: ?>
    <a href="student_view_course.php?topic_id=<?= $next_topic['id'] ?>" class="continue-btn">Continue Learning</a>
  <?php endif; ?>

<?php else: ?>
  <p>❌ You didn’t pass. Try again!</p>
  <a href="student_quiz.php?topic_id=<?= $topic_id ?>" class="retry-btn">Retry Quiz</a>
<?php endif; ?>
  </div> <!-- end result-box -->
</div> <!-- end main-content -->
</div> <!-- end container -->
</body>
</html>
