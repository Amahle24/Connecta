<?php
session_start();
include 'db.php'; // this gives you $conn (MySQLi)

// Protect if Step 1 not done
$course_id = $_GET['course_id'] ?? null;
$student_id = $_SESSION['user_id'] ?? null;

if (!$student_id) {
  header("Location: login.php?redirect=enroll2.php?course_id=$course_id");
  exit;
}

// Fetch available courses
$sql = "SELECT id AS course_id, title, amount FROM courses";
$result = $conn->query($sql);

$courses = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course_id'];

    // Fetch selected course details
    $stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $course = $stmt->get_result()->fetch_assoc();

    if ($course) {
        $amount = $course['amount'];
        $course_name = $course['title'];

        // PayFast sandbox credentials
        $merchant_id = "10000100";
        $merchant_key = "46f0cd694581a";
        $return_url = "http://yourdomain.com/payfast_return.php";
        $cancel_url = "http://yourdomain.com/payfast_cancel.php";
        $notify_url = "http://yourdomain.com/payfast_notify.php";

        // Unique reference
        $payment_ref = "ENR-" . uniqid();

        // Save enrollment as "pending"
        $stmt = $conn->prepare("INSERT INTO enrollments 
            (student_id, course_id, progress, completed) 
            VALUES (?,?,?,?)");

            $user_id = $_SESSION['user_id'];
            $course = $_POST['course_id'];
            $progress = '0%';
            $complete = 'no';

            $stmt->bind_param("iiss", $user_id, $course, $progress, $complete);
            $stmt->execute();

        // Redirect to PayFast
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="UTF-8">
          <title>Redirecting to PayFast...</title>
        </head>
        <body onload="document.forms['payfast_form'].submit();">
          <p>Redirecting to secure PayFast payment...</p>
          <form action="https://sandbox.payfast.co.za/eng/process" method="post" name="payfast_form">
            <input type="hidden" name="merchant_id" value="<?= $merchant_id ?>">
            <input type="hidden" name="merchant_key" value="<?= $merchant_key ?>">
            <input type="hidden" name="return_url" value="<?= $return_url ?>">
            <input type="hidden" name="cancel_url" value="<?= $cancel_url ?>">
            <input type="hidden" name="notify_url" value="<?= $notify_url ?>">
            <input type="hidden" name="amount" value="<?= $amount ?>">
            <input type="hidden" name="item_name" value="<?= htmlspecialchars($course_name) ?>">
            <input type="hidden" name="m_payment_id" value="<?= $payment_ref ?>">
            <button type="submit">Click here if not redirected</button>
          </form>
        </body>
        </html>
        <?php
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enrollment - Step 2 Payment</title>
  <link rel="stylesheet" href="enrol.css">
</head>
<body>
  <div class="enroll-box">
    <h2>Step 2: Choose Your Course & Pay</h2>
    <form method="POST">
      <label>Select a Course</label>
      <?php
$selected_course = null;
if ($course_id) {
  foreach ($courses as $c) {
    if ($c['course_id'] == $course_id) {
      $selected_course = $c;
      break;
    }
  }
}
?>

<?php if ($selected_course): ?>
  <input type="hidden" name="course_id" value="<?= $selected_course['course_id'] ?>">
  <p><strong>Course:</strong> <?= htmlspecialchars($selected_course['title']) ?> — R<?= number_format($selected_course['amount'], 2) ?></p>
<?php else: ?>
  <label>Select a Course</label>
  <select name="course_id" required>
    <option value="">-- Choose a course --</option>
    <?php foreach ($courses as $c): ?>
      <option value="<?= $c['course_id'] ?>">
        <?= htmlspecialchars($c['title']) ?> — R<?= number_format($c['amount'], 2) ?>
      </option>
    <?php endforeach; ?>
  </select>
<?php endif; ?>
      <button type="submit">Proceed to PayFast</button>
    </form>
  </div>
</body>
</html>
