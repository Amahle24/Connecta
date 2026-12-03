<?php
// db connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "connectadb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// fake student_id (later from login session)
$student_id = 1;

$sql = "SELECT c.title, c.description, c.amount, c.featured_image, c.created_at 
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        WHERE e.student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Enrolled Courses</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>My Courses</h1>
    <div class="course-container">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="course-card">
                    <img src="<?php echo $row['image_url']; ?>" alt="<?php echo $row['title']; ?>">
                    <h2><?php echo $row['title']; ?></h2>
                    <p><?php echo $row['description']; ?></p>
                    <span class="price">R<?php echo $row['price']; ?></span>
                    <p><small>Enrolled on: <?php echo $row['enrolled_at']; ?></small></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>You haven’t enrolled in any courses yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php $conn->close(); ?>
