<?php
include 'db.php';

$quiz_id = $_POST['quiz_id'];
$answer_required = isset($_POST['answer_required']) ? 1 : 0;
$points = $_POST['points'];
$display_points = isset($_POST['display_points']) ? 1 : 0;
$time_limit = $_POST['time_limit'];
$time_unit = $_POST['time_unit'];
$feedback_mode = $_POST['feedback_mode'];
$attempts_allowed = $_POST['attempts_allowed'];
$passing_grade = $_POST['passing_grade'];
$max_questions = $_POST['max_questions'];

$stmt = $conn->prepare("INSERT INTO quiz_settings (quiz_id, answer_required, points, display_points, time_limit, time_unit, feedback_mode, attempts_allowed, passing_grade, max_questions) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iiisiisiii", $quiz_id, $answer_required, $points, $display_points, $time_limit, $time_unit, $feedback_mode, $attempts_allowed, $passing_grade, $max_questions);

if ($stmt->execute()) {
  echo "Quiz settings saved.";
} else {
  echo "Error: " . $stmt->error;
}
?>