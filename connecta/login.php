<?php
session_start();
include 'db.php';
$message = "";

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($email && $password && $role) {
        $sql = "SELECT user_id, first_name, password, role 
                FROM users 
                WHERE email = ? AND role = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['role'] = $user['role'];

                // Redirect directly based on role
if ($user['role'] === 'instructor') {
    // Check instructor status
    $stmt2 = $conn->prepare("SELECT status FROM instructors WHERE user_id = ?");
    $stmt2->bind_param("i", $user['user_id']);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    if ($result2->num_rows === 0) {
        // No instructor profile yet — redirect to registration
        header("Location: instructor_registor.php");
        exit;
    }

    $instructor = $result2->fetch_assoc();
    $status = $instructor['status'];

    if ($status === 'pending') {
        $message = "⛔ Your application is still under review.";
    } elseif ($status === 'rejected') {
        $message = "❌ Your application was rejected. Please contact support.";
    } elseif ($status === 'approved') {
        header("Location: dashboard_instructor.php"); // or wherever your instructor dashboard lives
        exit;
    }

                } elseif ($user['role'] === 'student') {
                    header("Location: student_dashboard.php");
                    exit;
                } elseif ($user['role'] === 'admin') {
                    header("Location: dashboard.php");
                    exit;
                }
            } else {
                $message = "❌ Incorrect password.";
            }
        } else {
            $message = "❌ No account found with that email and role.";
        }
        $stmt->close();
    } else {
        $message = "⚠️ Please enter email, password, and select role.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Connecta</title>
  <link rel="stylesheet" href="login.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<!-- back button -->
<a href="index.php" class="btn back-btn"><i class="fas fa-arrow-left"></i> Back</a>

<div class="container">
  <div class="left-panel">
    <h2>Welcome Back</h2>
    <p>Sign in to continue your journey with Connecta.</p>
    <a href="signup.php" class="btn secondary">Don't have an account? Sign Up</a>
  </div>

  <div class="right-panel">
    <form method="POST" class="sign-in-form">
      <h2>Login</h2>
      <?php if ($message): ?><p class="form-message"><?= $message ?></p><?php endif; ?>

      <div class="input-field">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" required placeholder="Email" />
      </div>

      <div class="input-field password-wrapper">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" id="password" required placeholder="Password" />
        <img src="icons/eye.png" class="toggle-password" 
             data-target="password" 
             data-open="icons/eye.png" 
             data-close="icons/see.png" 
             alt="toggle">
      </div>

      <div class="input-field">
        <i class="fas fa-user-tag"></i>
        <select name="role" required>
          <option value="">Select Role</option>
          <option value="student">Student</option>
          <option value="instructor">Instructor</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <input type="submit" name="login" value="Login" class="btn solid" />
    </form>
  </div>
</div>

<script>
document.querySelectorAll(".toggle-password").forEach(icon => {
  icon.addEventListener("click", () => {
    const targetId = icon.getAttribute("data-target");
    const input = document.getElementById(targetId);
    const openIcon = icon.getAttribute("data-open");
    const closeIcon = icon.getAttribute("data-close");

    if (input.type === "password") {
      input.type = "text";
      icon.src = closeIcon;
    } else {
      input.type = "password";
      icon.src = openIcon;
    }
  });
});
</script>

</body>
</html>
