
<?php

session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $topic_id = intval($_POST['topic_id'] ?? 0);
  $title = trim($_POST['title'] ?? '');
  $question_type = $_POST['question_type'] ?? '';
  $question_text = trim($_POST['question_text'] ?? '');
  $question_description = trim($_POST['question_description'] ?? '');
  $correct_answer = $_POST['correct_answer'] ?? '';

  // Confirm topic exists
$check = $conn->prepare("SELECT id FROM topics WHERE id = ?");
$check->bind_param("i", $topic_id);
$check->execute();
$result = $check->get_result();

  if ($topic_id === 0 || $title === '' || $question_text === '' || $correct_answer === '') {
    echo "❌ Missing required fields.";
    exit;
  }

  $stmt = $conn->prepare("INSERT INTO quizzes (topic_id, title, question_type, question_text, question_description, correct_answer, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
  $stmt->bind_param("isssss", $topic_id, $title, $question_type, $question_text, $question_description, $correct_answer);
  $success = $stmt->execute();

  if ($success) {
    echo "✅ Quiz saved with ID: " . $stmt->insert_id;
  } else {
    echo "❌ Error: " . $stmt->error;
  }
} else {
  echo "❌ Invalid request.";
}
?>
