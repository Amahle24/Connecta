<?php
session_start();
include 'db.php';

$student_id = $_SESSION['user_id'] ?? null;

if (!$student_id) {
  die("You must be logged in to view messages.");
}

// Fetch messages and replies for this student
$stmt = $conn->prepare("
  SELECT m.message, m.submitted_at AS student_sent,
         r.reply, r.replied_at AS instructor_replied,
         u.first_name AS instructor_name, c.title AS course_title
  FROM instructor_messages m
  LEFT JOIN instructor_replies r ON m.id = r.message_id
  JOIN users u ON m.instructor_id = u.user_id
  JOIN courses c ON m.course_id = c.id
  WHERE m.student_id = ?
  ORDER BY m.submitted_at DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$messages = $stmt->get_result();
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
  background-color: #f9fafb;
  margin: 0;
  padding: 2rem;
  color: #1f2937;
}

.message-thread {
  max-width: 700px;
  margin: auto;
  background-color: #ffffff;
  padding: 2rem;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.student-message-box {
  background-color: #e0f2fe;
  border-left: 4px solid #2563eb;
  padding: 1rem;
  border-radius: 8px;
  margin-bottom: 1.5rem;
}

.student-message-box p {
  margin: 0.5rem 0;
  font-size: 1rem;
}

.reply-box {
  background-color: #fef3c7;
  border-left: 4px solid #f59e0b;
  padding: 1rem;
  border-radius: 8px;
  margin-top: 0.5rem;
}

.reply-box p {
  margin: 0.5rem 0;
  font-size: 1rem;
}

em {
  font-size: 0.9rem;
  color: #6b7280;
}

h2 {
  text-align: center;
  font-size: 1.8rem;
  color: #2563eb;
  margin-bottom: 2rem;
}
</style>
<body>
  <div class="message-thread">
    <h2>Your Messages</h2>
    <?php while ($row = $messages->fetch_assoc()): ?>
      <div class="student-message-box">
        <p><strong>Course:</strong> <?= htmlspecialchars($row['course_title']) ?></p>
        <p><strong>Instructor:</strong> <?= htmlspecialchars($row['instructor_name']) ?></p>
        <p><strong>Your Message:</strong> <?= nl2br(htmlspecialchars($row['message'])) ?></p>
        <p><em>Sent on <?= $row['student_sent'] ?></em></p>

        <?php if (!empty($row['reply'])): ?>
          <div class="reply-box">
            <p><strong>Reply from Instructor:</strong> <?= nl2br(htmlspecialchars($row['reply'])) ?></p>
            <p><em>Replied on <?= $row['instructor_replied'] ?></em></p>
          </div>
        <?php else: ?>
          <p><em>No reply yet.</em></p>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </div>
</body>
</html>