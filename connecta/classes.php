<?php
session_start();
include 'db.php';


// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Search condition
$where = '';
$bindTypes = '';
$bindValues = [];


// Total count
$countSql = "SELECT COUNT(*) FROM courses $where";
$countStmt = $conn->prepare($countSql);

if ($bindValues) {
    $countStmt->bind_param($bindTypes, ...$bindValues);
}

$countStmt->execute();
$countStmt->bind_result($total);
$countStmt->fetch();
$countStmt->close();

$pages = max(1, ceil($total / $perPage));

// Fetch page data
$sql = "SELECT instructor_id, title, description, status, created_at 
        FROM courses 
        
        LIMIT $perPage OFFSET $offset";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

if ($bindValues) {
    $stmt->bind_param($bindTypes, ...$bindValues);
}

$stmt->execute();
$result = $stmt->get_result();
$rows = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Connecta - Classes</title>
    <style>
        /* Layout */
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  display: flex;
  background-color: #f4f6f8;
  color: #333;
}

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

.content {
  margin-left: 180px;
  padding: 2rem;
  flex-grow: 1;
}

.topbar {
  display: flex;
  justify-content: flex-end;
  margin-bottom: 1rem;
}

.user {
  font-weight: 500;
  text-align: right;
}

.table-section {
  background-color: #fff;
  padding: 1.5rem;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.table-actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.btn {
  background-color: #ff9011ff;
  color: #fff;
  padding: 0.5rem 1rem;
  text-decoration: none;
  border-radius: 4px;
  font-size: 0.9rem;
  transition: background-color 0.3s;
}

.btn:hover {
  background-color: #2980b9;
}

.btn.small {
  padding: 0.3rem 0.6rem;
  font-size: 0.8rem;
}

.btn.danger {
  background-color: #3c9ae7ff;
}

.btn.danger:hover {
  background-color: #eb7616ff;
}

.instructors {
  width: 100%;
  border-collapse: collapse;
}

.instructors th,
.instructors td {
  padding: 0.75rem;
  border-bottom: 1px solid #f7f2f2ff;
  text-align: left;
}

.instructors th {
  background-color: #ecf0f1;
  font-weight: 600;
}

.actions {
  display: flex;
  gap: 0.5rem;
}

.inline-del {
  display: inline;
}

.pagination {
  margin-top: 1rem;
  text-align: center;
}

.pagination a {
  margin: 0 0.5rem;
  text-decoration: none;
  color: #3498db;
}

.pagination span {
  font-weight: 500;
}
    </style>
</head>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Connecta Admin - Classes</title>
</head>
<body>
  <div class="sidebar">
    <h2>Connecta</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="student_section.php">Student Section</a>
    <a href="instructor_section.php">Instructor Section</a>
    <a href="classes.php" class="active">Courses</a>
    <a href="admin_invoices.php">Payment Invoice</a>
    <a href="report.php">Reports</a>
    <button class="logout" onclick="window.location.href='index.php'">Logout</button>
  </div>

  <main class="content">
    <header class="topbar">
      <div class="user">Welcome Admin<br><small>&lt;Course Section&gt;</small></div>
    </header>

    <section class="table-section">
      <div class="table-actions">
        <a href="add_edit.php" class="btn">+ Add Course</a>
        <div class="pager">Showing <?=count($rows)?> of <?=$total?></div>
      </div>

      <table class="instructors">
        <thead>
          <tr>
            <th>Instructor ID</th>
            <th>Course name</th>
            <th>Course description</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($rows)): ?>
            <tr><td colspan="5" style="text-align:center">No instructors found.</td></tr>
          <?php else: foreach($rows as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['instructor_id']) ?></td>
              <td><?= htmlspecialchars($r['title']) ?></td>
              <td><?= htmlspecialchars($r['description']) ?></td>
              <td><?= htmlspecialchars($r['status']) ?></td>
              <td class="actions">
                <a class="btn small" href="add_edit.php?id=<?= $r['instructor_id'] ?>">Edit</a>
                <form class="inline-del" method="post" action="delete.php" onsubmit="return confirmDelete();">
                  <input type="hidden" name="id" value="<?= $r['instructor_id'] ?>">
                  <button type="submit" class="btn small danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>

      <div class="pagination">
        <?php if($page>1): ?>
          <a href="?<?=http_build_query(['search'=>$search,'page'=>$page-1])?>">Prev</a>
        <?php endif; ?>
        <span>Page <?=$page?> / <?=$pages?></span>
        <?php if($page<$pages): ?>
          <a href="?<?=http_build_query(['search'=>$search,'page'=>$page+1])?>">Next</a>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <script src="script.js"></script>
</body>
</html>