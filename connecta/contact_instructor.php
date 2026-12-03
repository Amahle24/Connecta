<?php
session_start();
include 'db.php';

$student_id = $_SESSION['user_id'] ?? null;
$course_id = $_GET['course_id'] ?? null;

if (!$student_id || !$course_id) {
  die("Missing info.");
}
$stmt = $conn->prepare("SELECT u.user_id AS id, u.first_name, u.email 
                        FROM courses c 
                        JOIN users u ON c.instructor_id = u.user_id 
                        WHERE c.id = ?");
if (!$stmt) {
  die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $course_id);
$stmt->execute();
$instructor = $stmt->get_result()->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background-color: #f3f4f6;
  margin: 0;
  padding: 2rem;
  color: #1f2937;
}

.contact-wrapper {
  max-width: 600px;
  margin: auto;
  background-color: #ffffff;
  padding: 2rem;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

h2 {
  font-size: 1.8rem;
  color: #2563eb;
  margin-bottom: 1rem;
}

p {
  font-size: 1rem;
  margin-bottom: 0.5rem;
}

form {
  margin-top: 1.5rem;
}

textarea {
  width: 100%;
  padding: 0.8rem;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 1rem;
  resize: vertical;
  margin-top: 0.5rem;
}

button[type="submit"] {
  margin-top: 1rem;
  background-color: #2563eb;
  color: #fff;
  padding: 0.6rem 1.2rem;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
}

.back-btn {
  display: inline-block;
  margin-top: 2rem;
  background-color: #6b7280;
  color: #fff;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
}
</style>
<body>
  <div class="contact-wrapper">
    <h2>Contact Instructor</h2>
    <p><strong>Instructor:</strong> <?= htmlspecialchars($instructor['first_name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($instructor['email']) ?></p>

    <form method="POST" action="send_message.php">
      <input type="hidden" name="course_id" value="<?= $course_id ?>">
      <input type="hidden" name="instructor_id" value="<?= $instructor['id'] ?>">
      <label for="message">Your Message:</label>
      <textarea name="message" rows="4" required></textarea>
      <button type="submit">Send Message</button>
    </form>

    <a href="student_view_course.php?course_id=<?= $course_id ?>" class="back-btn">← Go Back to Course</a>
  </div>
</body>
</html>
