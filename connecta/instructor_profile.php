<?php
session_start();
include "db.php";

// Get instructor ID from URL
$instructor_id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Fetch instructor profile
$stmt = $conn->prepare("SELECT i.*, u.first_name, u.last_name, u.email, u.phone 
                        FROM instructors i 
                        LEFT JOIN users u ON i.user_id = u.user_id 
                        WHERE i.instructor_id = ?");
$stmt->bind_param("i", $instructor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ Instructor not found.";
    exit;
}

$instructor = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Profile - Connecta</title>
    
    <!-- Your existing CSS -->
    <!-- Instructor profile specific CSS -->
    
<style>
/* Instructor Profile Specific Styles */
.profile-header {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: white;
    padding: 40px 0;
    margin: -20px -20px 30px -20px;
}

.profile-content {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 30px;
    margin-top: -80px;
    position: relative;
    z-index: 2;
}

.profile-sidebar, .profile-main {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.profile-sidebar {
    text-align: center;
}

.profile-avatar {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: linear-gradient(45deg, var(--primary), var(--info));
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 48px;
    color: white;
    border: 5px solid white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.profile-name {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 5px;
    color: var(--dark);
}

.profile-title {
    color: var(--primary);
    font-weight: 600;
    margin-bottom: 15px;
}

.profile-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin: 25px 0;
}

.stat-item {
    text-align: center;
    padding: 15px;
    background: var(--light);
    border-radius: 10px;
}

.stat-value {
    font-size: 20px;
    font-weight: 700;
    color: var(--primary);
    display: block;
}

.stat-label {
    font-size: 12px;
    color: var(--text-light);
}

.contact-info {
    text-align: left;
    margin-top: 25px;
}

.contact-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 8px;
    transition: background-color 0.3s;
}

.contact-item:hover {
    background: var(--light);
}

.contact-icon {
    width: 40px;
    height: 40px;
    background: var(--light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: var(--primary);
}

.contact-details h4 {
    margin: 0;
    font-size: 14px;
    color: var(--text-light);
}

.contact-details p {
    margin: 2px 0 0;
    font-weight: 600;
    color: var(--dark);
}

.section-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--light);
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.info-item {
    padding: 15px;
    background: var(--light);
    border-radius: 10px;
}

.info-label {
    font-size: 12px;
    color: var(--text-light);
    text-transform: uppercase;
    font-weight: 600;
    margin-bottom: 5px;
}

.info-value {
    font-size: 16px;
    font-weight: 600;
    color: var(--dark);
}

.action-buttons {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-direction: column;
}

.btn-edit {
    background: var(--primary);
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    display: block;
}

.btn-back {
    background: var(--light);
    color: var(--dark);
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    display: block;
}

.courses-section {
    margin-top: 30px;
}

.course-card {
    display: flex;
    align-items: center;
    padding: 20px;
    background: var(--light);
    border-radius: 10px;
    margin-bottom: 15px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.course-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.course-icon {
    width: 50px;
    height: 50px;
    background: var(--primary);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: white;
    font-size: 20px;
}

.course-info {
    flex: 1;
}

.course-name {
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 5px;
}

.course-meta {
    display: flex;
    gap: 15px;
    font-size: 12px;
    color: var(--text-light);
}

.course-stats {
    text-align: right;
}

.students-count {
    font-size: 24px;
    font-weight: 700;
    color: var(--primary);
}

.students-label {
    font-size: 12px;
    color: var(--text-light);
}

.skills-section {
    margin-top: 30px;
}

.skill-item {
    margin-bottom: 15px;
}

.skill-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
}

.skill-name {
    font-weight: 600;
    color: var(--dark);
}

.skill-percentage {
    color: var(--primary);
    font-weight: 600;
}

.skill-bar {
    height: 8px;
    background: var(--light);
    border-radius: 4px;
    overflow: hidden;
}

.skill-progress {
    height: 100%;
    background: linear-gradient(90deg, var(--primary), var(--info));
    border-radius: 4px;
    transition: width 0.3s ease;
}

@media (max-width: 768px) {
    .profile-content {
        grid-template-columns: 1fr;
    }
    
    .profile-sidebar {
        margin-bottom: 20px;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .course-card {
        flex-direction: column;
        text-align: center;
    }
    
    .course-icon {
        margin-right: 0;
        margin-bottom: 15px;
    }
    
    .course-stats {
        text-align: center;
        margin-top: 10px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}
</style>
</head>
<body>
    
    <!-- Your existing sidebar -->
    <div class="sidebar">
        <div class="logo">Connecta</div>
        <div class="nav-menu">
            <div class="nav-item">
                <i>📊</i>
                <span class="nav-text">Dashboard</span>
            </div>
            <div class="nav-item">
                <i>👨‍🎓</i>
                <span class="nav-text">Student Section</span>
            </div>
            <div class="nav-item active">
                <i>👨‍🏫</i>
                <span class="nav-text">Instructor Section</span>
            </div>
            <div class="nav-item">
                <i>📚</i>
                <span class="nav-text">Classes</span>
            </div>
            <div class="nav-item">
                <i>💰</i>
                <span class="nav-text">Payment Invoice</span>
            </div>
        </div>
    </div>
<h1>Instructor Profile</h1>
<p><strong>Name:</strong> <?= htmlspecialchars($instructor['first_name'] . ' ' . $instructor['last_name']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($instructor['email']) ?></p>
<p><strong>Phone:</strong> <?= htmlspecialchars($instructor['phone']) ?></p>
<p><strong>Qualification:</strong> <?= htmlspecialchars($instructor['qualification']) ?></p>
<p><strong>Experience:</strong> <?= htmlspecialchars($instructor['experience']) ?></p>
<p><strong>Field:</strong> <?= htmlspecialchars($instructor['field']) ?></p>
<p><strong>Status:</strong> <?= htmlspecialchars($instructor['status']) ?></p>

<!-- Documents -->
<p><strong>ID Document:</strong> <a href="uploads/instructors/<?= htmlspecialchars($instructor['id_document']) ?>" target="_blank">View</a></p>
<p><strong>CV:</strong> <a href="uploads/instructors/<?= htmlspecialchars($instructor['cv']) ?>" target="_blank">View</a></p>
<p><strong>Qualification Docs:</strong> <a href="uploads/instructors/<?= htmlspecialchars($instructor['qualification_docs']) ?>" target="_blank">View</a></p>
    <!-- Main Content -->
    <div class="main-content">
        <?php if ($instructor_found): ?>
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="header">
                    <h1 class="page-title">Instructor Profile</h1>
                    <div class="user-info">
                        <div class="user-avatar">AD</div>
                        <span>Admin</span>
                    </div>
                </div>
            </div>

            <!-- Profile Content -->
            <div class="profile-content">
                <!-- Sidebar -->
                <div class="profile-sidebar">
                    <div class="profile-avatar">
                        👨‍🏫
                    </div>
                    <h2 class="profile-name"><?php echo htmlspecialchars($instructor->name); ?></h2>
                    <div class="profile-title"><?php echo htmlspecialchars($instructor->title); ?></div>
                    
                    <div class="profile-stats">
                        <div class="stat-item">
                            <span class="stat-value">5</span>
                            <span class="stat-label">Courses</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value">142</span>
                            <span class="stat-label">Students</span>
                        </div>
                    </div>

                    <div class="contact-info">
                        <div class="contact-item">
                            <div class="contact-icon">📧</div>
                            <div class="contact-details">
                                <h4>Email</h4>
                                <p><?php echo htmlspecialchars($instructor->email); ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">📱</div>
                            <div class="contact-details">
                                <h4>Phone</h4>
                                <p><?php echo htmlspecialchars($instructor->phone); ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">🏢</div>
                            <div class="contact-details">
                                <h4>Office</h4>
                                <p><?php echo htmlspecialchars($instructor->office_location); ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">🕒</div>
                            <div class="contact-details">
                                <h4>Office Hours</h4>
                                <p><?php echo htmlspecialchars($instructor->office_hours); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button class="btn-edit" onclick="editInstructor(<?php echo $instructor->id; ?>)">Edit Profile</button>
                        <a href="instructors.php" class="btn-back">Back to Instructors</a>
                    </div>
                </div>

                <!-- Main Profile Content -->
                <div class="profile-main">
                    <!-- Personal Information -->
                    <div class="section-title">Personal Information</div>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Employee ID</div>
                            <div class="info-value"><?php echo htmlspecialchars($instructor->employee_id); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Department</div>
                            <div class="info-value"><?php echo htmlspecialchars($instructor->department); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Join Date</div>
                            <div class="info-value"><?php echo date('F j, Y', strtotime($instructor->join_date)); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Employment Type</div>
                            <div class="info-value">Full-time</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Highest Degree</div>
                            <div class="info-value"><?php echo htmlspecialchars($instructor->highest_degree); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Specialization</div>
                            <div class="info-value"><?php echo htmlspecialchars($instructor->specialization); ?></div>
                        </div>
                    </div>

                    <!-- Assigned Courses -->
                    <div class="courses-section">
                        <div class="section-title">Assigned Courses</div>
                        <div class="course-card">
                            <div class="course-icon">🤖</div>
                            <div class="course-info">
                                <div class="course-name">Artificial Intelligence</div>
                                <div class="course-meta">
                                    <span>CS-401</span>
                                    <span>Mon, Wed 10:00 AM</span>
                                    <span>Room 201</span>
                                </div>
                            </div>
                            <div class="course-stats">
                                <div class="students-count">45</div>
                                <div class="students-label">Students</div>
                            </div>
                        </div>
                        <div class="course-card">
                            <div class="course-icon">🧠</div>
                            <div class="course-info">
                                <div class="course-name">Machine Learning</div>
                                <div class="course-meta">
                                    <span>CS-405</span>
                                    <span>Tue, Thu 2:00 PM</span>
                                    <span>Room 305</span>
                                </div>
                            </div>
                            <div class="course-stats">
                                <div class="students-count">38</div>
                                <div class="students-label">Students</div>
                            </div>
                        </div>
                    </div>

                    <!-- Skills & Expertise -->
                    <div class="skills-section">
                        <div class="section-title">Skills & Expertise</div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">Machine Learning</span>
                                <span class="skill-percentage">95%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 95%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">Python Programming</span>
                                <span class="skill-percentage">92%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 92%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">Data Analysis</span>
                                <span class="skill-percentage">88%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 88%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Biography -->
                    <div class="section-title" style="margin-top: 30px;">Biography</div>
                    <div class="info-item">
                        <p><?php echo htmlspecialchars($instructor->bio); ?></p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="header">
                <h1 class="page-title">Instructor Not Found</h1>
            </div>
            <div class="card">
                <div class="no-data">
                    <p>The requested instructor profile could not be found.</p>
                    <a href="instructors.php" class="btn btn-primary">Back to Instructors</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
    function editInstructor(id) {
        // Redirect to edit page or show edit modal
        alert('Edit functionality for instructor ID: ' + id);
        // window.location.href = 'edit-instructor.php?id=' + id;
    }

    // Animate skill bars on page load
    document.addEventListener('DOMContentLoaded', function() {
        const skillBars = document.querySelectorAll('.skill-progress');
        skillBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0';
            setTimeout(() => {
                bar.style.width = width;
            }, 100);
        });
    });
    </script>
</body>
</html>
