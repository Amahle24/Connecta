<?php
session_start();
include 'db.php';

$course_id = $_SESSION['course_id'];
$template_path = '';
$auto_issue = isset($_POST['auto_issue']) ? 1 : 0;

// Handle file upload
if (isset($_FILES['certificate_template']) && $_FILES['certificate_template']['error'] === UPLOAD_ERR_OK) {
  $upload_dir = 'uploads/certificates/';
  if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
  }
  $filename = basename($_FILES['certificate_template']['name']);
  $template_path = $upload_dir . time() . '_' . $filename;
  move_uploaded_file($_FILES['certificate_template']['tmp_name'], $template_path);
}

$stmt = $conn->prepare("INSERT INTO certificates (course_id, template_path, auto_issue) VALUES (?, ?, ?)");
$stmt->bind_param("isi", $course_id, $template_path, $auto_issue);

if ($stmt->execute()) {
  echo "Certificate setup saved.";
} else {
  echo "Error: " . $stmt->error;
}
?>