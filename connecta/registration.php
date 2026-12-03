<form method="POST" action="registration.php">
  <input type="text" name="name" placeholder="First Name" required>
  <input type="text" name="surname" placeholder="Last Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <input type="password" name="confirm_password" placeholder="Confirm Password" required>
  <button type="submit">Register</button>
</form>

<?php
// register.php
include 'db.php'; // your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $surname = $_POST['surname'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $stmt = $conn->prepare("INSERT INTO instructors (name, surname, email, password) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $surname, $email, $password);

  if ($stmt->execute()) {
    echo "Registration successful!";
  } else {
    echo "Error: " . $stmt->error;
  }
}

?>