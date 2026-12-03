<?php
include 'db.php';
$message = "";

// Handle signup
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'student';

    // Validate fields
    if (!$first_name || !$last_name || !$email || !$password || !$confirm_password || !$role) {
        $message = "⚠️ All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "❌ Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $message = "❌ Passwords do not match.";
    } else {
        // Check if email already exists
        $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "❌ Email already exists.";
        } else {
            // Hash password & insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (first_name, last_name, email, phone, password, role) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssss", $first_name, $last_name, $email, $phone, $hashed_password, $role);

            if ($stmt->execute()) {
                // Redirect to login with success message
                header("Location: login.php?registered=1");
                exit;
            } else {
                $message = "❌ Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connecta | Sign Up</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="signup.css" />
</head>
<body>

<!-- Back Button -->
<a href="index.php" class="btn back-btn"><i class="fas fa-arrow-left"></i> Back</a>

<div class="container">
  <!-- Left side (form) -->
  <div class="right-panel">
    <form method="POST" class="sign-up-form">
      <h2>Sign Up</h2>

      <?php if ($message): ?>
        <p class="form-message"><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>

      <div class="input-field">
        <i class="fas fa-user"></i>
        <input type="text" name="first_name" required placeholder="First Name" />
      </div>

      <div class="input-field">
        <i class="fas fa-user"></i>
        <input type="text" name="last_name" required placeholder="Last Name" />
      </div>

      <div class="input-field">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" required placeholder="Email" />
      </div>

      <div class="input-field">
        <i class="fas fa-phone"></i>
        <input type="text" name="phone" placeholder="Phone" />
      </div>

      <!-- Password field with eye toggle -->
      <div class="input-field password-wrapper">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" id="password" required placeholder="Password" />
        <img src="icons/eye.png" class="toggle-password" 
             data-target="password" 
             data-open="icons/eye.png" 
             data-close="icons/see.png" 
             alt="toggle">
      </div>

      <div class="input-field password-wrapper">
        <i class="fas fa-lock"></i>
        <input type="password" name="confirm_password" id="confirm_password" required placeholder="Confirm Password" />
        <img src="icons/eye.png" class="toggle-password" 
             data-target="confirm_password" 
             data-open="icons/eye.png" 
             data-close="icons/see.png" 
             alt="toggle">
      </div>

      <!-- Role dropdown -->
      <div class="input-field">
        <select name="role" required>
          <option value="" disabled selected>Select your role</option>
          <option value="student">Student</option>
          <option value="instructor">Instructor</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <button type="submit" name="signup" class="btn solid">Sign Up</button>
    </form>
  </div>

  <!-- Right side -->
  <div class="left-panel">
    <h2>Welcome!</h2>
    <p>Already have an account?</p>
    <a href="login.php" class="btn secondary">Login</a>
  </div>
</div>

<script>
  // Validate confirm password
  document.querySelector(".sign-up-form").addEventListener("submit", function(e) {
    const pw = document.getElementById("password").value;
    const confirm = document.getElementById("confirm_password").value;
    if (pw !== confirm) {
      alert("Passwords do not match.");
      e.preventDefault();
    }
  });

  // Toggle password visibility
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
