<?php
session_start();
include 'db.php';

// Search
$search = $_GET['search'] ?? '';

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Search condition
$where = '';
$bindTypes = '';
$bindValues = [];

// Total count
$countSql = "SELECT COUNT(*) FROM users $where";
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
$sql = "SELECT user_id, first_name, last_name, email, phone, role, created_at 
        FROM users 
        WHERE role = 'student' 
        ORDER BY user_id ASC 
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
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Connecta — Student Section</title>
<style>

  /* styles.css - simple responsive layout */
*{box-sizing:border-box;}
body{margin:0;background:#f6f6f6;color:#222;font-family: Arial, sans-serif;}
.layout{display:flex;min-height:100vh}

.sidebar {
  width: 240px; /* or whatever width you want */
  background-color: #000305ff;
  color: white;
  padding: 20px;
  flex-shrink: 0;
  position: relative;
  z-index: 1;
  font-family: Arial, sans-serif;


}

.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
    font-family: Arial, sans-serif;
}
/* sidebar */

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

/* main content */
.content{flex:1;background:#fff;padding:18px;}
.topbar{display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;border-bottom:1px solid #eee}
.search-wrap form{display:flex;gap:8px}
.search-wrap input{padding:8px 10px;width:360px;border:1px solid #ccc;border-radius:20px}
.search-wrap button{padding:8px 12px;border-radius:6px}

/* table */
.table-section{padding:18px 0}
.table-actions{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
.btn{background:#ff8c00;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none;border:none;cursor:pointer}
.btn.ghost{background:transparent;color:#333;border:1px solid #ccc}
.btn.small{padding:6px 8px;font-size:.9rem}
.btn.danger{background:#c0392b}
.pager{color:#666}

/* instructor table */
table.instructors{width:100%;border-collapse:collapse;margin-top:8px}
table.instructors th, table.instructors td{padding:8px 10px;text-align:left;border-bottom:1px solid #f0f0f0}
.actions{display:flex;gap:8px}
.inline-del{display:inline}

/* form */
.form-wrap{max-width:760px;margin:32px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.05)}
.form-wrap label{display:block;margin:8px 0}
.form-wrap input[type="text"], .form-wrap input[type="email"], .form-wrap textarea, .form-wrap select {width:100%;padding:8px;border:1px solid #ccc;border-radius:6px}
.form-wrap textarea{min-height:100px}

/* login page */
.login-page{display:flex;align-items:center;justify-content:center;height:100vh;background:#f0f2f5}
.login-card{background:#fff;padding:28px;border-radius:8px;box-shadow:0 6px 20px rgba(0,0,0,.08);width:320px}
.login-card input{width:100%;padding:10px;margin:6px 0;border:1px solid #ddd;border-radius:6px}
.error{background:#ffe7e7;color:#b00000;padding:8px;border-radius:6px}

/* pagination */
.pagination{margin-top:12px;display:flex;gap:10px;align-items:center}
.pagination a{color:#333;text-decoration:none;padding:6px 10px;border:1px solid #eee;border-radius:6px}

/* small devices */
@media (max-width:800px){
  .sidebar{display:none}
  .search-wrap input{width:160px}
}

</style>
</head>
<body>
<div class="layout">
      <div class="sidebar">
        <h2>Connecta</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="student_section.php"class="active">Student Section</a>
        <a href="instructor_section.php" >Instructor Section</a>
        <a href="classes.php">Courses</a>
        <a href="admin_invoices.php">Payment Invoice</a>
        <a href="report.php">Reports</a>
        <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>
  </aside>
  <main class="content">
    <header class="topbar">
      <div class="search-wrap">
        <form method="get" action="student_section.php">
        </form>
      </div>
      <div class="user">Welcome Admin<br><small>&lt;Student Section&gt;</small></div>
    </header>

    <section class="table-section">
      <div class="table-actions">
        <a href="add_edit.php" class="btn">+ Add Student</a>
        <div class="pager">Showing <?=count($rows)?> of <?=$total?></div>
      </div>

      <table class="instructors">
        <thead>
          <tr>
            <th>Student Number</th>
            <th>Name</th>
            <th>Surname</th>
            <th>Email</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if(empty($rows)): ?>
          <tr><td colspan="5" style="text-align:center">No student found.</td></tr>
        <?php else: foreach($rows as $r): ?>
<tr>
  <td><?= htmlspecialchars($r['user_id']) ?></td>
  <td><?= htmlspecialchars($r['first_name']) ?></td>
  <td><?= htmlspecialchars($r['last_name']) ?></td>
  <td><?= htmlspecialchars($r['email']) ?></td>
  <td class="actions">
    <a class="btn small" href="add_edit.php?id=<?= $r['user_id'] ?>">Edit</a>
    <form class="inline-del" method="post" action="delete.php" onsubmit="return confirmDelete();">
      <input type="hidden" name="id" value="<?= $r['user_id'] ?>">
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
</div>

<script src="script.js"></script>
</body>
</html>
