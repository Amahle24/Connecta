<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$errors = [];
$editing = false;
$data = [
    'first_name' => '',
    'last_name' => '',
    'email' => '',
    'phone' => '',
    'password' => '',
    'role' => 'instructor'
];

// If editing
if (!empty($_GET['id'])) {
    $editing = true;
    $id = (int)$_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $found = $result->fetch_assoc();
    $stmt->close();

    if ($found) {
        $data = $found;
    } else {
        header('Location: index.php');
        exit;
    }
}

// If form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'first_name' => trim($_POST['first_name'] ?? ''),
        'last_name'  => trim($_POST['last_name'] ?? ''),
        'email'      => trim($_POST['email'] ?? ''),
        'phone'      => trim($_POST['phone'] ?? ''),
        'password'   => $_POST['password'] ?? '',
        'role'       => 'instructor'
    ];

    if ($data['first_name'] === '') $errors[] = "First name is required";
    if ($data['last_name'] === '') $errors[] = "Last name is required";
    if ($data['email'] === '') $errors[] = "Email is required";
    if (!$editing && $data['password'] === '') $errors[] = "Password is required";

    if (empty($errors)) {
        if ($editing) {
            $id = (int)$_POST['id'];
            $sql = "UPDATE users SET first_name=?, last_name=?, email=?, phone=?, role=? WHERE user_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $data['first_name'], $data['last_name'], $data['email'], $data['phone'], $data['role'], $id);
            $stmt->execute();
            $stmt->close();
        } else {
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $created_at = date('Y-m-d H:i:s');
            $sql = "INSERT INTO users (first_name, last_name, email, phone, password, role, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $data['first_name'], $data['last_name'], $data['email'], $data['phone'], $hashedPassword, $data['role'], $created_at);
            $stmt->execute();
            $stmt->close();
        }

        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= $editing ? 'Edit' : 'Add' ?> Instructor</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="form-wrap">
  <a href="index.php" class="back">&larr; Back to list</a>
  <h2><?= $editing ? 'Edit' : 'Add' ?> Instructor</h2>

  <?php if ($errors): ?>
    <div class="error">
      <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="post" action="add_edit.php<?= $editing ? '?id=' . $data['user_id'] : '' ?>">
    <?php if ($editing): ?>
      <input type="hidden" name="id" value="<?= (int)$data['user_id'] ?>">
    <?php endif; ?>

    <label>First Name
      <input type="text" name="first_name" value="<?= htmlspecialchars($data['first_name']) ?>" required>
    </label>
    <label>Last Name
      <input type="text" name="last_name" value="<?= htmlspecialchars($data['last_name']) ?>" required>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
    </label>
    <label>Phone
      <input type="text" name="phone" value="<?= htmlspecialchars($data['phone']) ?>">
    </label>
    <?php if (!$editing): ?>
      <label>Password
        <input type="password" name="password" required>
      </label>
    <?php endif; ?>

    <div style="margin-top:12px;">
      <button type="submit" class="btn"><?= $editing ? 'Save Changes' : 'Add Instructor' ?></button>
      <a href="index.php" class="btn ghost">Cancel</a>
    </div>
  </form>
</div>
</body>
</html>