<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $course_id = $_GET['id'] ?? null;
  if (!$course_id) {
    die("Course ID is missing.");
  }

  $stmt = $conn->prepare("SELECT title, description FROM courses WHERE id = ?");
  $stmt->bind_param("i", $course_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $course = $result->fetch_assoc();

  if (!$course) {
    die("Course not found.");
  }

  // Output styled form
  echo "
  <!DOCTYPE html>
  <html lang='en'>
  <head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Edit Course</title>
    <style>
      body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f4f6f8;
        padding: 40px;
        color: #333;
      }
      .edit-container {
        max-width: 600px;
        margin: auto;
        background-color: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      }
      h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #222;
      }
      label {
        display: block;
        margin-top: 20px;
        font-weight: bold;
        color: #555;
      }
      input[type='text'],
      textarea {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
        background-color: #fdfdfd;
      }
      textarea {
        resize: vertical;
        height: 120px;
      }
      button {
        margin-top: 30px;
        width: 100%;
        padding: 12px;
        background-color: #ffa500;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.2s ease;
      }
      button:hover {
        background-color: #e69500;
      }
    </style>
  </head>
  <body>
    <div class='edit-container'>
      <h2>Edit Your Course</h2>
      <form method='POST' action='edit_course.php'>
        <input type='hidden' name='course_id' value='{$course_id}'>
        <label>Title</label>
        <input type='text' name='title' value='" . htmlspecialchars($course['title']) . "' required>

        <label>Description</label>
        <textarea name='description' required>" . htmlspecialchars($course['description']) . "</textarea>

        <button type='submit' name='resubmit'>Resubmit for Approval</button>
      </form>
    </div>
  </body>
  </html>
  ";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course_id = $_POST['course_id'] ?? null;
  $title = $_POST['title'] ?? '';
  $description = $_POST['description'] ?? '';

  if (!$course_id || $title === '' || $description === '') {
    die("Missing course data.");
  }

  $stmt = $conn->prepare("UPDATE courses SET title = ?, description = ?, status = 'pending_approval' WHERE id = ?");
  $stmt->bind_param("ssi", $title, $description, $course_id);
  $stmt->execute();

  echo "
  <!DOCTYPE html>
  <html lang='en'>
  <head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Course Updated</title>
    <style>
      body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f4f6f8;
        padding: 40px;
        text-align: center;
        color: #333;
      }
      .message {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        padding: 20px;
        border-radius: 8px;
        display: inline-block;
        font-size: 18px;
      }
    </style>
  </head>
  <body>
    <div class='message'>Course resubmitted for approval.</div>
    <script>setTimeout(() => window.location.href = 'view_course.php', 2000);</script>
  </body>
  </html>
  ";
}
?>