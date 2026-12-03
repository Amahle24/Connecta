<?php
session_start();
include "db.php";

// ✅ Ensure instructor is logged in first
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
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

  // Handle optional CV upload


  // Update users table
  $stmt_update_user = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE user_id = ?");
  $stmt_update_user->bind_param("ssssi", $first_name, $last_name, $email, $phone, $user_id);
  $stmt_update_user->execute();


  if ($stmt->execute()) {
    $message = "✅ Profile updated successfully.";
  } else {
    $message = "❌ Update failed: " . $stmt->error;
  }
}

// ✅ Fetch instructor profile
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$instructor = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Profile</title>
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
      <a href="student_dashboard.php">Dashboard</a>
      <a href="student_profile.php"class="active">Profile</a>
      <a href="student_courses.php" >My Courses</a>
      <a href="report_issue.php">Report Issue</a>
      <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>
<div class="main-content">
<h1>Student Profile</h1>

<?php if ($message): ?>
  <p class="message"><?= $message ?></p>
<?php endif; ?>

<div class="profile">
  <p><strong>Name:</strong> <?= htmlspecialchars($user['first_name']) ?></p>
  <p><strong>Surname:</strong> <?= htmlspecialchars($user['last_name']) ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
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

    <button type="submit" name="update">Save Changes</button>
  </form>
</div>
 </div>
</body>
</html>