<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
// review_course.php
include 'db.php';

$course_id = $_POST['course_id'];

if (isset($_POST['approve'])) {
  $stmt = $conn->prepare("UPDATE courses SET status = 'published' WHERE id = ?");
  $stmt->bind_param("i", $course_id);
  $stmt->execute();
}

if (isset($_POST['reject'])) {
  $reason = $_POST['reason'];
  $stmt = $conn->prepare("UPDATE courses SET status = 'rejected' WHERE id = ?");
  $stmt->bind_param("i", $course_id);
  $stmt->execute();

  $feedback = $conn->prepare("INSERT INTO course_feedback (course_id, reason) VALUES (?, ?)");
  $feedback->bind_param("is", $course_id, $reason);
  $feedback->execute();
}
header("Location: admin_review.php");
exit;
 ?>

</body>
</html>
