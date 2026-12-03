<!DOCTYPE html>
<html lang="en">
<head>
<?php
session_start();
include 'db.php';

// Pending course approvals
$pendingCourses = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM courses WHERE status = 'pending_approval'");
if ($row = $result->fetch_assoc()) {
    $pendingCourses = $row['total'];
}

// Pending withdrawal approvals
$pendingWithdrawals = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM withdrawals WHERE status = 'pending'");
if ($row = $result->fetch_assoc()) {
    $pendingWithdrawals = $row['total'];
}

// Pending instructor reports
$pendingReports = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM instructor_reports WHERE status = 'open'");
if ($row = $result->fetch_assoc()) {
    $pendingReports = $row['total'];
}

// Pending instructor applications
$pendingInstructors = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM instructors WHERE status = 'pending'");
if ($row = $result->fetch_assoc()) {
    $pendingInstructors = $row['total'];
}

// Pending payment proofs
$pendingProofs = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM payment_proofs WHERE status = 'pending'");
if ($row = $result->fetch_assoc()) {
    $pendingProofs = $row['total'];
}

// Pending student issue reports
$pendingIssues = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM issues WHERE status = 'pending'");
if ($row = $result->fetch_assoc()) {
    $pendingIssues = $row['total'];
}

// ✅ Unified notification count
$pendingCount = $pendingCourses + $pendingWithdrawals + $pendingReports + $pendingInstructors + $pendingProofs + $pendingIssues;

// Published courses
$totalCourses = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM courses WHERE status = 'published'");
if ($row = $result->fetch_assoc()) {
    $totalCourses = $row['total'];
}

// Instructors
$totalInstructors = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'instructor'");
if ($row = $result->fetch_assoc()) {
    $totalInstructors = $row['total'];
}

// Students
$totalStudents = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'student'");
if ($row = $result->fetch_assoc()) {
    $totalStudents = $row['total'];
}
?>
<?php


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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connecta - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --info: #4895ef;
            --warning: #f5760eff;
            --light: #f8f9fa;
            --dark: #212529;
            --text: #333333;
            --text-light: #6c757d;
            --border: #dee2e6;
            --sidebar-width: 250px;
        }

        body {
            background-color: #f5f7fa;
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }


       
        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--dark);
        }

.user-info {
  display: flex;
  align-items: center;
  gap: 15px;
  position: relative;
}

.user-avatar {
  background-color: #333;
  color: #fff;
  border-radius: 50%;
  padding: 10px;
  font-weight: bold;
}

.notifications {
  position: relative;
}

.notification-link {
  color: #333;
  text-decoration: none;
  position: relative;
}

.notification-link .fas.fa-bell {
  font-size: 20px;
}

.badge {
  position: absolute;
  top: -5px;
  right: -10px;
  background-color: red;
  color: white;
  font-size: 12px;
  padding: 2px 6px;
  border-radius: 50%;
}

.notification-link:hover .fas.fa-bell {
  color: #ff9800;
}


        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 24px;
            color: white;
        }

        .stat-icon.instructors {
            background: linear-gradient(45deg, var(--primary), var(--info));
        }

        .stat-icon.students {
            background: linear-gradient(45deg, var(--warning), #f39010ff);
        }

        .stat-icon.courses {
            background: linear-gradient(45deg, #4cc9f0, #4895ef);
        }

        .stat-icon.attendance {
            background: linear-gradient(45deg, #3a0ca3, #4361ee);
        }

        .stat-info h3 {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
        }

        /* Dashboard Content */
        .dashboard-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark);
        }

        /* Search and Filter Controls */
        .controls {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box {
            display: flex;
            gap: 10px;
        }

        .search-box input, .search-box select {
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-size: 14px;
        }

        .search-box input {
            min-width: 250px;
        }

        /* Calendar Styles */
        .calendar {
            width: 100%;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .calendar-nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .calendar-nav button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            color: var(--text-light);
        }

        .calendar-title {
            font-weight: 600;
        }

        .today-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
        }

        .calendar-view {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .view-btn {
            padding: 5px 10px;
            border: 1px solid var(--border);
            background: white;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .view-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
        }

        .calendar-day-header {
            text-align: center;
            padding: 10px 0;
            font-weight: 600;
            color: var(--text-light);
            font-size: 14px;
        }

        .calendar-day {
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .calendar-day:hover {
            background-color: #f0f0f0;
        }

        .calendar-day.other-month {
            color: var(--text-light);
        }

        .calendar-day.today {
            background-color: var(--primary);
            color: white;
        }

        /* Student Table */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            font-weight: 600;
            color: var(--text-light);
            font-size: 14px;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary);
        }

        .btn-danger {
            background-color: var(--warning);
            color: white;
        }

        .btn-danger:hover {
            background-color: #f87b15ff;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }

        .modal-title {
            font-size: 20px;
            color: var(--dark);
        }

        .close {
            font-size: 24px;
            cursor: pointer;
            color: var(--text-light);
        }

        .close:hover {
            color: var(--dark);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-size: 14px;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .no-data {
            text-align: center;
            padding: 30px;
            color: var(--text-light);
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .dashboard-content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar .nav-text {
                display: none;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .controls {
                flex-direction: column;
            }
            
            .search-box {
                width: 100%;
            }
            
            .search-box input {
                flex: 1;
            }
        }

        @media (max-width: 576px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                display: none;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>


    <div class="sidebar">
        <h2>Connecta</h2>
        <a href="dashboard.php"class="active">Dashboard</a>
        <a href="student_section.php">Student Section</a>
        <a href="instructor_section.php">Instructor Section</a>
        <a href="classes.php">Course</a>
        <a href="admin_invoices.php">Payment Invoice</a>
        <a href="report.php">Reports</a>
        <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="page-title">Dashboard</h1>
<div class="user-info">
  <div class="user-avatar">AD</div>
  <span>Admin</span>

  <div class="notifications">
    <a href="admin_review.php" class="notification-link">
      <i class="fas fa-bell"></i>
      <?php if ($pendingCount > 0): ?>
        <span class="badge"><?= $pendingCount ?></span>
      <?php endif; ?>
    </a>
  </div>
</div>
      </div>

        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon instructors">
                    👨‍🏫
                </div>
                <div class="stat-info">
                    <h3>Instructors</h3>
                    <div class="stat-value" id="instructorCount"><?= $totalInstructors ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon students">
                    👨‍🎓
                </div>
                <div class="stat-info">
                    <h3>Students</h3>
                    <div class="stat-value" id="studentCount"><?= $totalStudents ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon courses">
                    📚
                </div>
                <div class="stat-info">
                    <h3>Total Courses</h3>
                    <div class="stat-value" id="coursesCount"><?= $totalCourses ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon attendance">
                    ✅
                </div>
                <div class="stat-info">
                    <h3>Today's Attendance</h3>
                    <div class="stat-value" id="attendanceCount">0</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
 <main class="content">
    <header class="topbar">
      <h2>Student Section</h2>
      <button class="btn" id="addStudentBtn">+ Add New Student</button>
    </header>

    <div class="main-grid">
      <!-- Student Table -->
      <section class="table-section">
        <table>
          <thead>
            <tr>
              <th>Student ID</th>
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
     <form method="post" action="delete.php" onsubmit="return confirm('Are you sure you want to delete this user?');">
       <input type="hidden" name="id" value="<?= $r['user_id'] ?>">
       <button type="submit" class="btn small danger">Delete</button>
     </form>
      </td>
    </tr>
  <?php endforeach; endif; ?>
</tbody>
        </table>

      </section>

      <!-- Calendar Sidebar -->
      <aside class="calendar-panel">
        <div class="card-header">
          <h2 class="card-title">Calendar</h2>
        </div>
        <div class="calendar">
          <div class="calendar-header">
            <div class="calendar-nav">
              <button>&lt;</button>
              <div class="calendar-title">October 2025</div>
              <button>&gt;</button>
            </div>
            <button class="today-btn">Today</button>
          </div>
          <div class="calendar-view">
      <button class="view-btn">Month</button>
            <button class="view-btn">Week</button>
            <button class="view-btn active">Day</button>
          </div>
          <div class="calendar-grid">
            <div class="calendar-day-header">Sun</div>
            <div class="calendar-day-header">Mon</div>
            <div class="calendar-day-header">Tue</div>
            <div class="calendar-day-header">Wed</div>
            <div class="calendar-day-header">Thu</div>
            <div class="calendar-day-header">Fri</div>
            <div class="calendar-day-header">Sat</div>
          </div>
        </div>
      </aside>
    </div>
  </main>

  <!-- Add Student Modal -->
  <div class="modal" id="studentModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title">Add New Student</h2>
        <span class="close">&times;</span>
      </div>
   <form id="studentForm" method="post" action="add_student.php">
  <div class="form-group">
    <label for="first_name">First Name</label>
    <input type="text" name="first_name" id="first_name" required>
  </div>
  <div class="form-group">
    <label for="last_name">Last Name</label>
    <input type="text" name="last_name" id="last_name" required>
  </div>
  <div class="form-group">
    <label for="email">Email</label>
    <input type="email" name="email" id="email" required>
  </div>
  <div class="form-group">
    <label for="phone">Phone</label>
    <input type="tel" name="phone" id="phone" required>
  </div>
  <div class="form-group">
    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>
  </div>
  <button type="submit" class="btn">Submit</button>
</form>
<?php if (isset($_GET['success'])): ?>
  <div class="alert success">Student added successfully!</div>
<?php endif; ?>
   
        </div>
    </div>

    <script>
        const countEl = document.getElementById('coursesCount');
        const target = parseInt(countEl.textContent);
        let current = 0;

        const interval = setInterval(() => {
        if (current < target) {
            current++;
            countEl.textContent = current;
        } else {
            clearInterval(interval);
        }
        }, 50);
        // Sample initial data
        let students = [
            {
                id: 2,
                name: "Chuckles McLaugherson",
                birthdate: "1996-04-01",
                gender: "male",
                address: "123 Laughing Lane, Jollyville, Happyland",
                phone: "+1 (555) 123-4567",
                email: "chuckles@mail.com",
                enrolledIn: "VICKY"
            },
            {
                id: 3,
                name: "Giggles O'Haha",
                birthdate: "1998-09-15",
                gender: "female",
                address: "456 Smiley Street, Grinkest, Joytown",
                phone: "+1 (555) 987-6543",
                email: "giggles@mail.com",
                enrolledIn: "VICKY"
            },
            {
                id: 4,
                name: "Snickers Shorife",
                birthdate: "2000-12-25",
                gender: "male",
                address: "789 Chuckle Circle, Shortjwille, Hilaria",
                phone: "+1 (555) 585-5555",
                email: "snickers@mail.com",
                enrolledIn: "VICKY"
            }
        ];
        let instructors = [];
        let courses = [];
        let attendance = [];

        // DOM elements
        const studentsTableBody = document.getElementById('studentsTableBody');
        const studentModal = document.getElementById('studentModal');
        const studentForm = document.getElementById('studentForm');
        const addStudentBtn = document.getElementById('addStudentBtn');
        const closeModalBtn = document.querySelector('.close');
        const cancelBtn = document.getElementById('cancelBtn');
        const searchName = document.getElementById('searchName');
        const searchGender = document.getElementById('searchGender');
        
        // Stats elements
        const studentsCount = document.getElementById('studentsCount');
        const instructorsCount = document.getElementById('instructorsCount');
        const coursesCount = document.getElementById('coursesCount');
        const attendanceCount = document.getElementById('attendanceCount');

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            renderStudentsTable();
            updateStats();
            generateCalendar();
            
            // Event listeners
            addStudentBtn.addEventListener('click', openAddStudentModal);
            closeModalBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);
            studentForm.addEventListener('submit', saveStudent);
            searchName.addEventListener('input', filterStudents);
            searchGender.addEventListener('change', filterStudents);
            
            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target === studentModal) {
                    closeModal();
                }
            });
        });

        // Render students table
        function renderStudentsTable(studentsToRender = students) {
            studentsTableBody.innerHTML = '';
            
            if (studentsToRender.length === 0) {
                studentsTableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="no-data">No students found</td>
                    </tr>
                `;
                return;
            }
            
            studentsToRender.forEach(student => {
                const row = document.createElement('tr');
                
                row.innerHTML = `
                    <td>${student.id}</td>
                    <td>${student.name}</td>
                    <td>${student.birthdate}</td>
                    <td>${student.gender}</td>
                    <td>${student.email}</td>
                    <td>${student.phone}</td>
                    <td>${student.enrolledIn}</td>
                    <td class="actions">
                        <button class="btn btn-primary" onclick="editStudent(${student.id})">Edit</button>
                        <button class="btn btn-danger" onclick="deleteStudent(${student.id})">Delete</button>
                    </td>
                `;
                
                studentsTableBody.appendChild(row);
            });
        }

        // Filter students based on search criteria
        function filterStudents() {
            const nameFilter = searchName.value.toLowerCase();
            const genderFilter = searchGender.value;
            
            const filteredStudents = students.filter(student => {
                const nameMatch = student.name.toLowerCase().includes(nameFilter);
                const genderMatch = !genderFilter || student.gender === genderFilter;
                
                return nameMatch && genderMatch;
            });
            
            renderStudentsTable(filteredStudents);
        }

        // Update stats counters
        function updateStats() {
            studentsCount.textContent = students.length;
            instructorsCount.textContent = instructors.length;
            coursesCount.textContent = courses.length;
            attendanceCount.textContent = attendance.length;
        }

        // Generate calendar
        function generateCalendar() {
            const calendarGrid = document.querySelector('.calendar-grid');
            // Clear existing days (except headers)
            while (calendarGrid.children.length > 7) {
                calendarGrid.removeChild(calendarGrid.lastChild);
            }
            
            // October 2025 starts on Wednesday (index 3)
            const startDay = 3;
            const daysInMonth = 31;
            const daysInPrevMonth = 30; // September has 30 days
            
            // Add days from previous month
            for (let i = 0; i < startDay; i++) {
                const day = document.createElement('div');
                day.className = 'calendar-day other-month';
                day.textContent = daysInPrevMonth - startDay + i + 1;
                calendarGrid.appendChild(day);
            }
            
            // Add days from current month
            const today = new Date();
            for (let i = 1; i <= daysInMonth; i++) {
                const day = document.createElement('div');
                day.className = 'calendar-day';
                // Mark today if it matches
                if (today.getDate() === i && today.getMonth() === 9 && today.getFullYear() === 2025) {
                    day.classList.add('today');
                }
                day.textContent = i;
                calendarGrid.appendChild(day);
            }
            
            // Add days from next month to complete the grid
            const totalCells = 42; // 6 rows * 7 days
            const remainingCells = totalCells - (startDay + daysInMonth);
            for (let i = 1; i <= remainingCells; i++) {
                const day = document.createElement('div');
                day.className = 'calendar-day other-month';
                day.textContent = i;
                calendarGrid.appendChild(day);
            }
        }

        // Open modal for adding a new student
        function openAddStudentModal() {
            studentForm.reset();
            document.getElementById('studentId').value = '';
            studentModal.style.display = 'flex';
        }

        // Open modal for editing a student
        function editStudent(id) {
            const student = students.find(s => s.id === id);
            if (!student) return;
            
            document.getElementById('studentId').value = student.id;
            document.getElementById('name').value = student.name;
            document.getElementById('birthdate').value = student.birthdate;
            document.getElementById('gender').value = student.gender;
            document.getElementById('address').value = student.address;
            document.getElementById('phone').value = student.phone;
            document.getElementById('email').value = student.email;
            document.getElementById('enrolledIn').value = student.enrolledIn;
            
            studentModal.style.display = 'flex';
        }

        // Save student (add or update)
        function saveStudent(e) {
            e.preventDefault();
            
            const id = document.getElementById('studentId').value;
            const name = document.getElementById('name').value;
            const birthdate = document.getElementById('birthdate').value;
            const gender = document.getElementById('gender').value;
            const address = document.getElementById('address').value;
            const phone = document.getElementById('phone').value;
            const email = document.getElementById('email').value;
            const enrolledIn = document.getElementById('enrolledIn').value;
            
            const studentData = {
                name,
                birthdate,
                gender,
                address,
                phone,
                email,
                enrolledIn
            };
            
            if (id) {
                // Update existing student
                const index = students.findIndex(s => s.id === parseInt(id));
                if (index !== -1) {
                    students[index] = { ...students[index], ...studentData };
                }
            } else {
                // Add new student
                const newId = students.length > 0 ? Math.max(...students.map(s => s.id)) + 1 : 1;
                students.push({
                    id: newId,
                    ...studentData
                });
            }
            
            renderStudentsTable();
            updateStats();
            closeModal();
        }

        // Delete student
        function deleteStudent(id) {
            if (confirm('Are you sure you want to delete this student?')) {
                students = students.filter(student => student.id !== id);
                renderStudentsTable();
                updateStats();
            }
        }

        // Close modal
        function closeModal() {
            studentModal.style.display = 'none';
        }

            document.addEventListener('DOMContentLoaded', function () {
      const modal = document.getElementById('studentModal');
      const openBtn = document.getElementById('addStudentBtn');
      const closeBtn = document.querySelector('.modal .close');
      const cancelBtn = document.getElementById('cancelBtn');

      function showModal() {
        modal.style.display = 'flex';
      }

      function hideModal() {
        modal.style.display = 'none';
      }

      openBtn.addEventListener('click', showModal);
      closeBtn.addEventListener('click', hideModal);
      cancelBtn.addEventListener('click', hideModal);

      window.addEventListener('click', function (e) {
        if (e.target === modal) hideModal();
      });
    });

    </script>
</body>
</html>