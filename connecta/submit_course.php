<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include 'db.php';

// ✅ Get course ID and instructor ID
$course_id = $_POST['course_id'] ?? $_SESSION['course_id'] ?? null;
$instructor_id = ($_SESSION['role'] === 'instructor') ? $_SESSION['user_id'] : null;

if (!$course_id || !$instructor_id) {
  die("Course ID or instructor not found. Please log in and save course info first.");
}

// ✅ Save as Draft
if (isset($_POST['save'])) {
  $stmt = $conn->prepare("UPDATE courses SET status = 'draft' WHERE id = ?");
  $stmt->bind_param("i", $course_id);
  $stmt->execute();

  echo "<p style='color:gray;'>Course saved as draft.</p>";
  echo "<script>setTimeout(() => window.location.href = 'instructor_dashboard.php', 2000);</script>";
  exit;
}

// ✅ Publish
if (isset($_POST['publish'])) {
  $errors = [];

  // Validate title and description
  $check = $conn->prepare("SELECT title, description FROM courses WHERE id = ?");
  $check->bind_param("i", $course_id);
  $check->execute();
  $result = $check->get_result();

  if ($result->num_rows === 0) {
    $errors[] = "Course not found. Please save course info first.";
  } else {
    $course = $result->fetch_assoc();
    $title = trim($course['title']);
    $description = trim($course['description']);

    if ($title === '' || $description === '') {
      $errors[] = "Title and description are required.";
    }
  }

  if (!empty($errors)) {
    foreach ($errors as $error) {
      echo "<p style='color:red;'>$error</p>";
    }
    exit;
  }

  // ✅ Handle featured image upload
  $featured_image_path = null;

  if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = 'connecta/assets/images/';
    if (!is_dir($upload_dir)) {
      mkdir($upload_dir, 0755, true);
    }

$filename = time() . '_' . basename($_FILES['featured_image']['name']);
$target_path = $upload_dir . '/' . $filename;

if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target_path)) {
  $featured_image_path = $filename; // ✅ just the filename
}
  }

  if ($featured_image_path) {
  $stmt = $conn->prepare("UPDATE courses SET featured_image = ? WHERE id = ?");
  $stmt->bind_param("si", $featured_image_path, $course_id);
  $stmt->execute();
}
$destination = null;

if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
  $tmpPath = $_FILES['video_file']['tmp_name'];
  $originalName = basename($_FILES['video_file']['name']);
  $destination = 'uploads/videos/' . $originalName;

  if (move_uploaded_file($tmpPath, $destination)) {
    echo "Video uploaded to: " . $destination;
  } else {
    echo "Failed to move uploaded file.";
    $destination = null; // fallback
  }
}

  // ✅ Update course with image and status
  $stmt = $conn->prepare("UPDATE courses SET status = 'pending_approval', featured_image = ?, instructor_id = ? WHERE id = ?");
  $stmt->bind_param("sii", $featured_image_path, $instructor_id, $course_id);
  $stmt->execute();

if ($destination) {
  $stmt = $conn->prepare("UPDATE courses SET intro_video_path = ? WHERE id = ?");
  $stmt->bind_param("si", $destination, $course_id);
  $stmt->execute();
}
  
  // ✅ Notify admin
  $message = "New course submitted for approval.";
  $notify = $conn->prepare("INSERT INTO admin_notifications (course_id, message) VALUES (?, ?)");
  $notify->bind_param("is", $course_id, $message);
  $notify->execute();

  echo "<p style='color:green;'>Course has been sent to the admin for approval. You will be notified about its status shortly.</p>";
  echo "<script>setTimeout(() => window.location.href = 'view_course.php', 3000);</script>";
  exit;
}
?>