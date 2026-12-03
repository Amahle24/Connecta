<?php
session_start();
include 'db.php';

$message = "";

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("⚠️ You must log in first.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id        = $_SESSION['user_id']; // from session
    $date_of_birth  = $_POST['date_of_birth'];
    $qualification  = $_POST['qualification'];
    $experience     = $_POST['experience'];
    $field          = $_POST['field'];
    $street_number  = $_POST['street_number'];
    $street_name    = $_POST['street_name'];
    $suburb         = $_POST['suburb'];
    $city           = $_POST['city'];
    $province       = $_POST['province'];
    $postal_code    = $_POST['postal_code'];

    // Upload folder
    $upload_dir = "uploads/instructors/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    function saveFile($field, $upload_dir) {
        if (!empty($_FILES[$field]['name'])) {
            $fname = uniqid() . "_" . basename($_FILES[$field]['name']);
            $target = $upload_dir . $fname;
            if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
                return $fname;
            }
        }
        return null;
    }

    $id_document        = saveFile("id_document", $upload_dir);
    $cv                 = saveFile("cv", $upload_dir);
    $qualification_docs = saveFile("qualification_docs", $upload_dir);

    $status = "pending";

    // Insert into DB
$sql = "INSERT INTO instructors (
    user_id, date_of_birth, qualification, experience, field, 
    street_number, street_name, suburb, city, province, postal_code, 
    id_document, cv, qualification_docs, status
) 
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "issssssssssssss",   // 1 int, 14 strings
    $user_id, $date_of_birth, $qualification, $experience, $field,
    $street_number, $street_name, $suburb, $city, $province, $postal_code,
    $id_document, $cv, $qualification_docs, $status
);


    if ($stmt->execute()) {
        header("Location: instructor_success.php?id=" . $conn->insert_id);
        exit();
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Instructor Application</title>
<link rel="stylesheet" href="instructor_registoe.css">
</head>
<body>
 
<div class="form-box">
  <h2>Instructor Application</h2>

  <?php if (!empty($message)) echo "<p style='color:red;'>$message</p>"; ?>

  <form method="POST" enctype="multipart/form-data">

    <!-- Date of Birth -->
    <label for="date_of_birth">Date of Birth</label>
    <input type="date" name="date_of_birth" id="date_of_birth" required>

    <!-- Qualification -->
    <label for="qualification">Highest Qualification</label>
    <input type="text" name="qualification" id="qualification" required>

    <!-- Experience -->
    <label for="experience">Experience</label>
    <textarea name="experience" id="experience" rows="4" required></textarea>

    <!-- Field -->
    <label for="field">Field of Expertise</label>
    <select name="field" id="field" required>
      <option value="">-- Select Field --</option>
      <option value="Marketing">Marketing</option>
      <option value="Tech">Tech</option>
      <option value="Business">Business</option>
      <option value="Other">Other</option>
    </select>

    <!-- Address -->
    <h3>Address</h3>
    <input type="text" name="street_number" placeholder="Street Number" required>
    <input type="text" name="street_name" placeholder="Street Name" required>
    <input type="text" name="suburb" placeholder="Suburb" required>
    <input type="text" name="city" placeholder="City" required>
    <input type="text" name="province" placeholder="Province" required>
    <input type="text" name="postal_code" placeholder="Postal Code" required>

    <!-- Documents -->
    <h3>Documents</h3>
    <label>Upload ID Copy/ Work Permit</label>
    <input type="file" name="id_document" accept="image/*,application/pdf" required>

    <label>Upload CV</label>
    <input type="file" name="cv" accept="application/pdf" required>

    <label>Upload Qualification Documents</label>
    <input type="file" name="qualification_docs" accept="image/*,application/pdf" required>

    <div class="form-buttons">
      <a href="index.php" class="back-btn">← Back</a>
      <button type="submit" class="yellow-btn">Submit Application</button>
    </div>

  </form>
</div>

</body>
</html>
