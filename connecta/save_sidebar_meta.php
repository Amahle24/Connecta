<?php
session_start();
include 'db.php';

$course_id = $_SESSION['course_id'];
$author_name = $_POST['author'];
$featured_image_path = '';

// Handle featured image upload
if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
  $upload_dir = 'uploads/featured/';
  if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
  }
  $filename = basename($_FILES['featured_image']['name']);
  $featured_image_path = $upload_dir . time() . '_' . $filename;
  move_uploaded_file($_FILES['featured_image']['tmp_name'], $featured_image_path);
}

// Save metadata
$stmt = $conn->prepare("INSERT INTO course_metadata (course_id, author_name, featured_image_path) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $course_id, $author_name, $featured_image_path);
$stmt->execute();

// Save categories
if (!empty($_POST['categories'])) {
  foreach ($_POST['categories'] as $category) {
    $cat_stmt = $conn->prepare("INSERT INTO course_categories (course_id, category_name) VALUES (?, ?)");
    $cat_stmt->bind_param("is", $course_id, $category);
    $cat_stmt->execute();
  }
}

// Save tags
if (!empty($_POST['tags'])) {
  $tags = explode(',', $_POST['tags']);
  foreach ($tags as $tag) {
    $tag = trim($tag);
    if ($tag !== '') {
      $tag_stmt = $conn->prepare("INSERT INTO course_tags (course_id, tag_name) VALUES (?, ?)");
      $tag_stmt->bind_param("is", $course_id, $tag);
      $tag_stmt->execute();
    }
  }
}

echo "Sidebar metadata saved.";
?>