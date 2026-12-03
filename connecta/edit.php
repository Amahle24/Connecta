<?php
include("db.php");

if (!isset($_GET['id'])) {
    die("Invalid Request!");
}

$id = $_GET['id'];

// Fetch record
$sql = "SELECT * FROM classes WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
} else {
    die("Record not found!");
}

// Update record
if (isset($_POST['update'])) {
    $class_name = $_POST['class_name'];
    $class_code = $_POST['class_code'];
    $instructor = $_POST['instructor'];
    $number_of_students = $_POST['number_of_students'];

    $update = "UPDATE classes 
               SET class_name='$class_name',
                   class_code='$class_code',
                   instructor='$instructor',
                   number_of_students='$number_of_students'
               WHERE id=$id";

    if ($conn->query($update) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Class</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    
    <div class="main">
        <h2>Edit Class</h2>
        <form method="POST">
            <label>Class Name:</label><br>
            <input type="text" name="class_name" value="<?php echo $row['class_name']; ?>" required><br><br>

            <label>Class Code:</label><br>
            <input type="text" name="class_code" value="<?php echo $row['class_code']; ?>" required><br><br>

            <label>Instructor:</label><br>
            <input type="text" name="instructor" value="<?php echo $row['instructor']; ?>" required><br><br>

            <label>Number of Students:</label><br>
            <input type="number" name="number_of_students" value="<?php echo $row['number_of_students']; ?>"
                required><br><br>

            <button type="submit" name="update" class="edit">Update</button>
            <a href="index.php" class="delete">Cancel</a>
        </form>
    </div>
</body>

</html>