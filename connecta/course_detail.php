<!DOCTYPE html>
<html>
<head>
  <title>Course Details</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f9f9f9;
      padding: 30px;
    }
    .course-container {
      max-width: 800px;
      margin: auto;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .course-container img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }
    .course-content {
      padding: 20px;
    }
    .course-content h2 {
      margin-top: 0;
    }
    .tabs {
      display: flex;
      border-bottom: 1px solid #ddd;
      margin-bottom: 15px;
    }
    .tab {
      padding: 10px 20px;
      cursor: pointer;
      border-bottom: 3px solid transparent;
    }
    .tab.active {
      border-color: #3498db;
      font-weight: bold;
    }
    .tab-content {
      display: none;
    }
    .tab-content.active {
      display: block;
    }

    .status-msg {
  background-color: #fef3c7;
  border-left: 4px solid #f59e0b;
  padding: 1rem;
  border-radius: 8px;
  margin-top: 1rem;
  font-size: 1rem;
  color: #92400e;
}

.enroll-btn {
  display: inline-block;
  margin-top: 1.5rem;
  background-color: #2563eb;
  color: #fff;
  padding: 0.8rem 1.5rem;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: background-color 0.2s ease;
}

.enroll-btn:hover {
  background-color: #1d4ed8;
}

    .enroll-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 16px;
      background-color: #e67e22;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-size: 15px;
    }
  </style>
  <script>
    function showTab(tabId) {
      document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
      document.getElementById(tabId).classList.add('active');
      document.querySelector('[data-tab="' + tabId + '"]').classList.add('active');
    }
  </script>
</head>
<body>
  <?php
  session_start();
  include 'db.php';
  $course_id = $_GET['id'] ?? null;

  $stmt = $conn->prepare("
    SELECT c.title, c.description, c.amount, c.featured_image, u.first_name AS instructor_name
    FROM courses c
    JOIN users u ON c.instructor_id = u.user_id
    WHERE c.id = ? AND c.status = 'published'
  ");
  $stmt->bind_param("i", $course_id);
  $stmt->execute();
  $course = $stmt->get_result()->fetch_assoc();

  $user_id = $_SESSION['user_id'] ?? null;
  $is_paid = $course['amount'] > 0;

  if ($user_id) {
    $enroll_link = $is_paid
      ? "enroll2.php?course_id=$course_id"
      : "enroll.php?course_id=$course_id";
  } else {
    $redirect_target = $is_paid ? "enroll2.php?course_id=$course_id" : "enroll.php?course_id=$course_id";
    $enroll_link = "login.php?redirect=" . urlencode($redirect_target);
  }
  ?>
  <div class="course-container">
    <?php if (!empty($course['featured_image'])): ?>
      <img src="uploads/<?= htmlspecialchars($course['featured_image']) ?>" alt="Course Image">
    <?php endif; ?>
    <div class="course-content">
      <h2><?= htmlspecialchars($course['title']) ?></h2>
      <p><strong>Instructor:</strong> <?= htmlspecialchars($course['instructor_name']) ?></p>
      <p><strong>Price:</strong> R<?= number_format($course['amount'], 2) ?></p>

      <div class="tabs">
        <div class="tab active" data-tab="overview" onclick="showTab('overview')">Overview</div>
        <div class="tab" data-tab="curriculum" onclick="showTab('curriculum')">Curriculum</div>
        <div class="tab" data-tab="instructor" onclick="showTab('instructor')">Instructor</div>
        <div class="tab" data-tab="reviews" onclick="showTab('reviews')">Reviews</div>
      </div>

      <div id="overview" class="tab-content active">
        <p><?= nl2br(htmlspecialchars($course['description'])) ?></p>
      </div>
      <div id="curriculum" class="tab-content">
        <p>Curriculum details coming soon...</p>
      </div>
      <div id="instructor" class="tab-content">
        <p><?= htmlspecialchars($course['instructor_name']) ?> is a passionate educator with expertise in this field.</p>
      </div>
<div id="reviews" class="tab-content">
  <?php
  // Fetch reviews/messages for this course
  $review_stmt = $conn->prepare("
    SELECT r.rating, r.comment, r.submitted_at, u.first_name AS student_name
    FROM course_reviews r
    JOIN users u ON r.student_id = u.user_id
    WHERE r.course_id = ?
    ORDER BY r.submitted_at DESC
  ");
  $review_stmt->bind_param("i", $course_id);
  $review_stmt->execute();
  $reviews = $review_stmt->get_result();

  if ($reviews->num_rows > 0):
    while ($review = $reviews->fetch_assoc()):
  ?>
      <div class="review-box">
        <p><strong><?= htmlspecialchars($review['student_name']) ?></strong> rated it <?= $review['rating'] ?>/5</p>
        <p><?= nl2br(htmlspecialchars($review['comment'])) ?></p>
        <p><em>Submitted on <?= date("d M Y", strtotime($review['submitted_at'])) ?></em></p>
        <hr>
      </div>
  <?php
    endwhile;
  else:
    echo "<p>No reviews yet. Be the first to enroll and share your experience!</p>";
  endif;
  ?>
</div>
<?php
if ($user_id) {
  // Check if student is already enrolled
  $enrolled_stmt = $conn->prepare("SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?");
  $enrolled_stmt->bind_param("ii", $user_id, $course_id);
  $enrolled_stmt->execute();
  $enrolled_result = $enrolled_stmt->get_result();

  if ($enrolled_result->num_rows > 0) {
    echo "<p class='status-msg'>✅ You are already enrolled in this course.</p>";
  } else {
    // Check if proof of payment is pending
    $proof_stmt = $conn->prepare("SELECT * FROM payment_proofs WHERE student_id = ? AND course_id = ? AND status = 'pending'");
    $proof_stmt->bind_param("ii", $user_id, $course_id);
    $proof_stmt->execute();
    $proof_result = $proof_stmt->get_result();

    if ($proof_result->num_rows > 0) {
      echo "<p class='status-msg'>🕒 Your payment is under review. You’ll be enrolled once it’s approved.</p>";
    } else {
      // Show enroll button or proof upload link
   if ($is_paid && $course_id) {
     echo "<a href='submit_proof.php?course_id=" . urlencode($course_id) . "' class='submit-btn'>Submit Proof of Payment</a>";
   } elseif ($enroll_link) {
    echo "<a href='" . htmlspecialchars($enroll_link) . "' class='enroll-btn'>Enroll Now</a>";
 }

    }
  }
} else {
  echo "<a href='$enroll_link' class='enroll-btn'>Login to Enroll</a>";
}
?>

    </div>
  </div>
</body>
</html>