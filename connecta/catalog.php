<!DOCTYPE html>
<html>
<head>
  <title>Course Catalog</title>
  <link rel="stylesheet" href="catalog.css">
  <style>
    body {

  font-family: 'Segoe UI', sans-serif;
  background-color: #f9f9f9;
  margin: 0;
  padding: 0;
}

.catalog-container {
  display: flex;
  align-items: flex-start;
  gap: 30px;
  padding: 20px;
}


/* Sidebar */
.catalog-sidebar {
  width: 250px;
  flex-shrink: 0;
  background-color: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}


.catalog-sidebar h3 {
  margin-top: 0;
  font-size: 18px;
  color: #333;
}

.catalog-sidebar label {
  display: block;
  margin-bottom: 8px;
  font-size: 14px;
  color: #555;
}

.catalog-main {
  flex: 1;
}

/* Course Grid */
.catalog-course-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 20px;
}


/* Course Card */
.catalog-course-card {
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  overflow: hidden;
  transition: transform 0.2s ease;
}

.catalog-course-card:hover {
  transform: translateY(-4px);
}

.catalog-course-card img {
  width: 100%;
  height: 160px;
  object-fit: cover;
}

.catalog-course-card .info {
  padding: 15px;
}

.catalog-course-card h3 {
  font-size: 18px;
  margin: 0 0 8px;
  color: #0f0c4eff;
}

.catalog-course-card .instructor {
  font-size: 14px;
  color: #777;
  margin-bottom: 10px;
}

.catalog-course-card .description {
  font-size: 14px;
  color: #555;
  margin-bottom: 12px;
}

.catalog-course-card .price {
  font-size: 16px;
  font-weight: bold;
  color: #09ce09ff;
  margin-bottom: 10px;
}

.catalog-course-card .price .original {
  text-decoration: line-through;
  color: #999;
  font-weight: normal;
  margin-left: 8px;
}

.view-btn {
  margin-left:30px;
  display: inline-flex;
  justify-content: center; /* horizontal centering */
  align-items: center;     /* vertical centering */
  width: 250px;
  height: 40px;
  background-color: #ffa600ff;
  color: #fff;
  text-decoration: none;
  border-radius: 6px;
  font-size: 14px;
  transition: background-color 0.2s ease;
}

.view-btn:hover {
  background-color: #02070eff;
}
  </style>
</head>
<body>
  
<div class="catalog-container">
  <aside class="catalog-sidebar">
  <h3>Course Categories</h3>
  <label><input type="checkbox"> Backend</label>
  <label><input type="checkbox"> CSS</label>
  <label><input type="checkbox"> Frontend</label>
  <label><input type="checkbox"> IT & Software</label>
  <label><input type="checkbox"> Fashion</label>
  <label><input type="checkbox"> Programming Language</label>
  <label><input type="checkbox"> Technology</label>

  <hr>

  <h3>Instructors</h3>
  <label><input type="checkbox"> James Sam</label>
  </aside>
<main class="catalog-main">
  <div class="catalog-course-grid">

      <?php
      include 'db.php';
$stmt = $conn->prepare("
  SELECT c.id, c.title, c.description, c.featured_image, c.amount, u.first_name AS instructor_name, u.last_name
  FROM courses c
  JOIN users u ON c.instructor_id = u.user_id
  WHERE c.status = 'published'
  ORDER BY c.created_at DESC
");
      $stmt->execute();
      $result = $stmt->get_result();

      while ($course = $result->fetch_assoc()) {
echo "<div class='catalog-course-card'>";

$image_path = !empty($course['featured_image']) 
  ? 'uploads/instructors/' . $course['featured_image'] 
  : 'uploads/default_course.jpg';

echo "<img src='" . htmlspecialchars($image_path) . "' alt='Course Image'>";
echo "<div class='catalog-info'>";
echo "<h3>" . htmlspecialchars($course['title']) . "</h3>";
echo "<p class='instructor'>" . htmlspecialchars($course['instructor_name']) . "</p>";
echo "<p class='description'>" . htmlspecialchars(substr($course['description'], 0, 80)) . "...</p>";

// Price logic with discount styling
$original_price = $course['original_price'] ?? null;
$amount = $course['amount'];
if ($original_price && $original_price > $amount) {
  echo "<p class='price'><span class='discounted'>R" . number_format($amount, 2) . "</span> <span class='original'>R" . number_format($original_price, 2) . "</span></p>";
} else {
  echo "<p class='price'>R" . number_format($amount, 2) . "</p>";
}

echo "<a href='course_detail.php?id=" . $course['id'] . "' class='view-btn'>See More</a>";
echo "</div></div>";
      }
      ?>
    </div>
  </main>
</div>
</body>
</html>