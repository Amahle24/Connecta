<?php
include 'db.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Application Success</title>
  <link rel="stylesheet" href="instructor_success.css">
</head>
<body>

<div class="form-box">
  <h2>Instructor Application</h2>

  <div class="success-box">
    <p>✅ Application submitted successfully. Awaiting approval.</p>


    <a href="status_check_instructor.php<?php echo !empty($_GET['id']) ? '?id=' . $_GET['id'] : ''; ?>" 
       class="status-btn">View My Status</a>
  </div>
</div>

</body>
</html>
