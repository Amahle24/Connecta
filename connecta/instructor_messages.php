<?php
session_start();
include 'db.php';

$instructor_id = $_SESSION['user_id'] ?? null;

$stmt = $conn->prepare("SELECT m.*, s.first_name AS student_name 
                        FROM instructor_messages m 
                        JOIN users s ON m.student_id = s.user_id 
                        WHERE m.instructor_id = ? 
                        ORDER BY m.submitted_at DESC");
$stmt->bind_param("i", $instructor_id);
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
  background-color: #f3f4f6;
  margin: 0;
  padding: 2rem;
  color: #1f2937;
}

.messages-wrapper {
  max-width: 800px;
  margin: auto;
  background-color: #ffffff;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.06);
}

h2 {
  font-size: 2rem;
  color: #2563eb;
  margin-bottom: 2rem;
  text-align: center;
}

.message-box {
  background-color: #e0f2fe;
  border-left: 5px solid #2563eb;
  padding: 1rem 1.2rem;
  border-radius: 10px;
  margin-bottom: 1.5rem;
}

.message-box p {
  margin: 0.5rem 0;
  font-size: 1rem;
}

form {
  margin-bottom: 1.5rem;
  padding: 1rem 1.2rem;
  background-color: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
}

textarea {
  width: 100%;
  padding: 0.8rem;
  font-size: 1rem;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  resize: vertical;
  margin-bottom: 0.8rem;
}

button[type="submit"] {
  background-color: #2563eb;
  color: #fff;
  padding: 0.6rem 1.2rem;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

button[type="submit"]:hover {
  background-color: #1d4ed8;
}

.reply-box {
  background-color: #fef3c7;
  border-left: 5px solid #f59e0b;
  padding: 1rem 1.2rem;
  border-radius: 10px;
  margin-bottom: 1.5rem;
}

.reply-box p {
  margin: 0.5rem 0;
  font-size: 1rem;
}

.back-btn {
  display: inline-block;
  margin-top: 2rem;
  background-color: #6b7280;
  color: #fff;
  padding: 0.6rem 1.2rem;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
  transition: background-color 0.2s ease;
}

.back-btn:hover {
  background-color: #4b5563;
}
</style>
<body>
  <div class="messages-wrapper">
    <h2>Messages from Students</h2>

    <?php while ($row = $messages->fetch_assoc()): ?>
      <div class="message-box">
        <p><strong>From:</strong> <?= htmlspecialchars($row['student_name']) ?></p>
        <p><strong>Course ID:</strong> <?= $row['course_id'] ?></p>
        <p><strong>Message:</strong> <?= nl2br(htmlspecialchars($row['message'])) ?></p>
        <p><em>Sent at: <?= $row['submitted_at'] ?></em></p>
      </div>
      <form method="POST" action="send_reply.php">
        <input type="hidden" name="message_id" value="<?= $row['id'] ?>">
        <textarea name="reply" rows="2" placeholder="Write a reply..." required></textarea>
      <button type="submit">Reply</button>
      </form>
      <?php
$reply_stmt = $conn->prepare("SELECT reply, replied_at FROM instructor_replies WHERE message_id = ?");
$reply_stmt->bind_param("i", $row['id']);
$reply_stmt->execute();
$replies = $reply_stmt->get_result();

while ($reply = $replies->fetch_assoc()):
?>
  <div class="reply-box">
    <p><strong>Reply:</strong> <?= nl2br(htmlspecialchars($reply['reply'])) ?></p>
    <p><em>Replied at: <?= $reply['replied_at'] ?></em></p>
  </div>
<?php endwhile; ?>
    <?php endwhile; ?>

    <a href="dashboard_instructor.php" class="back-btn">← Go Back to Dashboard</a>
  </div>
</body>
</html>
