<style>
  .logo-container {
  text-align: center;
  margin-bottom: 30px;

}

.logo-container img {
  max-width: 190px;
  height: auto;
  margin-right: 50px;
  display: inline-block;
}
</style>
<link rel="stylesheet" href="style.css">
<div class="sidebar">
  <div class="logo-container">

  <img src="assets/images/logo.jpg" alt="Connecta Logo">
</div>

    <div class="sidebar">
        <h2>Connecta</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="student_section.php">Student Section</a>
        <a href="instructor_section.php">Instructor Section</a>
        <a href="classes.php">Courses</a>
        <a href="admin_invoices.php"class="active">Payment Invoice</a>
        <a href="report.php" >Reports</a>
        <button class="logout" onclick="window.location.href='index.php'">Logout</button>
    </div>
  <button class="logout" onclick="window.location.href='index.php'">Logout</button>
</div>
