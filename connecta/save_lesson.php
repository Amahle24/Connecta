<?php
session_start();
include 'db.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
header('Content-Type: application/json');

// Collect input
$topic_id = $_POST['topic_id'] ?? null;
$lesson_name = $_POST['lesson_name'] ?? '';
$lesson_description = $_POST['lesson_description'] ?? '';
$lesson_image = '';
$lesson_video = '';

// Validate required fields
if (!is_numeric($topic_id) || empty($lesson_name)) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Missing or invalid topic ID or lesson name.",
        "received" => $topic_id
    ]);
    exit;
}

// Handle image upload
if (isset($_FILES['lesson_image']) && $_FILES['lesson_image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = 'uploads/lessons/images/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    $filename = time() . '_' . basename($_FILES['lesson_image']['name']);
    $lesson_image = $upload_dir . $filename;
    move_uploaded_file($_FILES['lesson_image']['tmp_name'], $lesson_image);
}

// Handle video upload
if (isset($_FILES['lesson_video']) && $_FILES['lesson_video']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = 'uploads/lessons/videos/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    $filename = time() . '_' . basename($_FILES['lesson_video']['name']);
    $lesson_video = $upload_dir . $filename;
    move_uploaded_file($_FILES['lesson_video']['tmp_name'], $lesson_video);
}

// Save to database
try {
    $stmt = $conn->prepare("INSERT INTO lessons (topic_id, name, description, image_path, video_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $topic_id, $lesson_name, $lesson_description, $lesson_image, $lesson_video);
    $stmt->execute();

    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "message" => "Lesson saved successfully."
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Error saving lesson.",
        "details" => $e->getMessage()
    ]);
}
?>