<?php
session_start();
require 'vendor/autoload.php';
use Dompdf\Dompdf;
include 'db.php';

// ✅ Get session values
$student_id = $_SESSION['user_id'] ?? null;
$course_id = $_SESSION['course_id'] ?? null;

if (!$student_id || !$course_id) {
  die("Access denied. Missing student or course info.");
}

// ✅ Fetch student name from users table
$student_stmt = $conn->prepare("SELECT first_name, last_name FROM users WHERE user_id = ? AND role = 'student'");
$student_stmt->bind_param("i", $student_id);
$student_stmt->execute();
$student_result = $student_stmt->get_result();
$student = $student_result->fetch_assoc();
$student_name = $student ? $student['first_name'] . ' ' . $student['last_name'] : 'Student';

// ✅ Fetch course title and instructor name
$course_stmt = $conn->prepare("
  SELECT c.title AS course_title, u.first_name AS instructor_first, u.last_name AS instructor_last
  FROM courses c
  JOIN users u ON c.instructor_id = u.user_id
  WHERE c.id = ?
");
$course_stmt->bind_param("i", $course_id);
$course_stmt->execute();
$course_result = $course_stmt->get_result();
$course = $course_result->fetch_assoc();
$course_title = $course['course_title'] ?? 'Course';
$instructor_name = $course ? $course['instructor_first'] . ' ' . $course['instructor_last'] : 'Instructor';

$date = date('F j, Y');

// ✅ Build styled HTML
$html = "
  <style>
    body {
      font-family: 'Georgia', serif;
      background: #fdfdfd;
      color: #2c3e50;
    }
    .certificate {
      width: 600px;
      padding: 10px;
      border: 10px solid #2c3e50;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
      text-align: center;
      margin: 0 auto;
    }
    h1 {
      font-size: 36px;
      color: #e67e22;
      margin-bottom: 10px;
    }
    h2 {
      font-size: 28px;
      color: #34495e;
      margin: 20px 0;
    }
    h3 {
      font-size: 24px;
      color: #16a085;
    }
    .signature-area {
      margin-top: 40px;
      font-style: italic;
    }
    .branding {
      margin-top: 30px;
      font-weight: bold;
      font-size: 18px;
      color: #2980b9;
    }
  </style>

  <div class='certificate'>
    <h1>CERTIFICATE of Completion</h1>
    <p>AWARDED TO</p>
    <h2>$student_name</h2>
    <p>has successfully completed the course titled:</p>
    <h3>$course_title</h3>
    <p>Instructor: $instructor_name</p>
    <p>Date: $date</p>
    <div class='signature-area'>
      <p>__________________________</p>
      <p>$instructor_name</p>
    </div>
    <div class='branding'>Connecta</div>
  </div>
";

// ✅ Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("certificate.pdf", ["Attachment" => true]);
exit;