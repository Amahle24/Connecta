<style>
    .certificate {
  width: 800px;
  margin: auto;
  padding: 40px;
  border: 2px solid #333;
  font-family: 'Georgia', serif;
  text-align: center;
  background: #fff;
}

.certificate h1 {
  font-size: 32px;
  color: #333;
  margin-bottom: 10px;
}

.certificate h2 {
  font-size: 28px;
  margin: 20px 0;
  color: #000;
}

.certificate h3 {
  font-size: 24px;
  color: #0056b3;
}

.signature-area {
  margin-top: 40px;
}

.branding {
  margin-top: 30px;
  font-size: 20px;
  color: #f4b400;
  font-weight: bold;
}
.download-btn {
  display: inline-block;
  margin: 30px auto 0;
  padding: 14px 28px;
  background-color: #8e44ad;
  color: #fff;
  font-size: 18px;
  font-weight: bold;
  text-decoration: none;
  border-radius: 6px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  transition: background-color 0.3s ease, transform 0.2s ease;
}

.download-btn:hover {
  background-color: #e7d04cff;
  transform: scale(1.05);
}
</style>
<?php
session_start();
include 'db.php';

$student_id = $_SESSION['user_id'] ?? null;
$course_id = $_GET['course_id'] ?? $_SESSION['course_id'] ?? null;
if ($student_id) {
  $stmt = $conn->prepare("SELECT first_name, last_name FROM users WHERE user_id = ? AND role = 'student'");
  $stmt->bind_param("i", $student_id);
  $stmt->execute();
  $result = $stmt->get_result(); // ✅ call once
  $student = $result->fetch_assoc(); // ✅ use result here
  $student_name = $student ? $student['first_name'] . ' ' . $student['last_name'] : 'Student';
}

// Get course details
$stmt = $conn->prepare("SELECT c.title, u.first_name, u.last_name  
                        FROM courses c  
                        JOIN users u ON c.instructor_id = u.user_id  
                        WHERE c.id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

if ($course) {
  $course_title = $course['title'] ?? 'Untitled Course';
  $instructor_name = $course['first_name'] . ' ' . $course['last_name'];
} else {
  $course_title = 'Untitled Course';
  $instructor_name = 'Instructor';
}
?>

<!-- ✅ Now your HTML can safely use those variables -->
<div class="certificate">
  <h1>CERTIFICATE of Completion</h1>
  <p>AWARDED TO</p>
  <h2><?php echo htmlspecialchars($student_name); ?></h2>
  <p>has successfully completed the course titled:</p>
  <h3><?php echo htmlspecialchars($course_title); ?></h3>
  <p>Instructor: <?php echo htmlspecialchars($instructor_name); ?></p>
  <p>Date: <?php echo date('F j, Y'); ?></p>
  <div class="signature-area">
    <p>__________________________</p>
    <p><?php echo htmlspecialchars($instructor_name); ?></p>
  </div>
  <div class="branding">Connecta</div>
</div>
<a href="student_courses.php" target="_blank" class="download-btn">Go Back</a>
<a href="generate_certificate.php" target="_blank" class="download-btn">Download Your Certificate</a>