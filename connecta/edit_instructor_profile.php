<?php
session_start();
include "db.php";

// ✅ Ensure instructor is logged in first
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'instructor') {
  echo "⛔ Access denied.";
  exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// ✅ Now it's safe to fetch user info
$stmt_user = $conn->prepare("SELECT first_name, last_name, email, phone FROM users WHERE user_id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user_result = $stmt_user->get_result();
$user = $user_result->fetch_assoc();

// ✅ Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
  $first_name = $_POST['first_name'];
  $last_name = $_POST['last_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $qualification = $_POST['qualification'];
  $experience = $_POST['experience'];
  $field = $_POST['field'];
  $city = $_POST['city'];
  $province = $_POST['province'];

  // Handle optional CV upload
  $cv = null;
  if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
    $filename = time() . '_' . basename($_FILES['cv']['name']);
    $target_path = 'uploads/instructors/' . $filename;
    move_uploaded_file($_FILES['cv']['tmp_name'], $target_path);
    $cv = $filename;
  }

  // Update users table
  $stmt_update_user = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE user_id = ?");
  $stmt_update_user->bind_param("ssssi", $first_name, $last_name, $email, $phone, $user_id);
  $stmt_update_user->execute();

  // Update instructors table
  if ($cv) {
    $stmt = $conn->prepare("UPDATE instructors SET qualification = ?, experience = ?, field = ?, city = ?, province = ?, cv = ? WHERE user_id = ?");
    $stmt->bind_param("ssssssi", $qualification, $experience, $field, $city, $province, $cv, $user_id);
  } else {
    $stmt = $conn->prepare("UPDATE instructors SET qualification = ?, experience = ?, field = ?, city = ?, province = ? WHERE user_id = ?");
    $stmt->bind_param("sssssi", $qualification, $experience, $field, $city, $province, $user_id);
  }

  if ($stmt->execute()) {
    $message = "✅ Profile updated successfully.";
  } else {
    $message = "❌ Update failed: " . $stmt->error;
  }
}

// ✅ Fetch instructor profile
$stmt = $conn->prepare("SELECT * FROM instructors WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$instructor = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Instructor Profile</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; padding: 2rem; background: #f9f9fc; }
    .sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 200px;
    height: 100%;
    background: #111;
    color: #fff;
    padding-top: 20px;
    z-index: 1;

}

.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    padding: 12px;
    color: white;
    text-decoration: none;
    margin: 2px 0;
}

.sidebar a:hover, .sidebar a.active {
    background: orange;
    color: black;
}

.logout {
    display: block;
    margin: 20px auto;
    padding: 10px;
    width: 80%;
    background: red;
    color: white;
    border: none;
    cursor: pointer;
}
.main-content {
    margin-left: 190px;
    padding: 20px;
}
    h1 { color: #070707f6; }
    .message { margin-bottom: 1rem; color: green; }
    .profile, .edit-form { background: #fff; padding: 1rem; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); margin-bottom: 2rem; }
    label { display: block; margin-top: 1rem; }
    input[type="text"], input[type="file"] { width: 100%; padding: 0.5rem; margin-top: 0.3rem; }
    button { margin-top: 1rem; padding: 0.5rem 1rem; background: #fd9103ff; color: #fff; border: none; border-radius: 4px; }
  </style>
</head>
<body>
    
    <div class="sidebar">
        <h2>Connecta</h2>
        <a href="dashboard_instructor.php">Dashboard</a>
        <a href="edit_instructor_profile.php" class="active">Profile</a>
        <a href="view_course.php">My courses</a>
        <a href="earnings.php">Earnings</a>
        <a href="sec_header.php">Upload Material</a>
        <a href="instructor_messages.php">Student feedbacks</a>
        <a href="instructor_report.php">Report</a>
        <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>
<div class="main-content">
<h1>Instructor Profile</h1>

<?php if ($message): ?>
  <p class="message"><?= $message ?></p>
<?php endif; ?>

<div class="profile">
  <p><strong>Qualification:</strong> <?= htmlspecialchars($instructor['qualification']) ?></p>
  <p><strong>Experience:</strong> <?= htmlspecialchars($instructor['experience']) ?></p>
  <p><strong>Field:</strong> <?= htmlspecialchars($instructor['field']) ?></p>
  <p><strong>City:</strong> <?= htmlspecialchars($instructor['city']) ?></p>
  <p><strong>Province:</strong> <?= htmlspecialchars($instructor['province']) ?></p>
  <p><strong>CV:</strong> 
    <?php if ($instructor['cv']): ?>
      <a href="uploads/instructors/<?= htmlspecialchars($instructor['cv']) ?>" target="_blank">View CV</a>
    <?php else: ?>
      Not uploaded
    <?php endif; ?>
  </p>
</div>

<div class="edit-form">
  <form method="POST" enctype="multipart/form-data">
      <h2>Personal Info</h2>
    <label>First Name</label>
    <input type="text" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required>

    <label>Last Name</label>
    <input type="text" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
    <label>Qualification</label>
    <input type="text" name="qualification" value="<?= htmlspecialchars($instructor['qualification']) ?>" required>

    <label>Experience</label>
    <input type="text" name="experience" value="<?= htmlspecialchars($instructor['experience']) ?>" required>

    <label>Field</label>
    <input type="text" name="field" value="<?= htmlspecialchars($instructor['field']) ?>" required>

    <label>City</label>
    <input type="text" name="city" value="<?= htmlspecialchars($instructor['city']) ?>">

    <label>Province</label>
    <input type="text" name="province" value="<?= htmlspecialchars($instructor['province']) ?>">

    <label>Update CV (optional)</label>
    <input type="file" name="cv" accept=".pdf,.doc,.docx">

    <button type="submit" name="update">Save Changes</button>
  </form>
</div>
 </div>
</body>
</html>