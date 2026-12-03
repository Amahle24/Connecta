<?php
session_start();
include 'db.php'; 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connecta - Inclusive Learning Platform</title>
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="indexs.css">
</head>

<body>

<!-- Top Bar -->
<div class="top-bar">
<!-- Left side (contacts) -->
<div class="left-items">
    <div class="contact-item">
        <img src="icons/phone.png" alt="Phone Icon">
        <a href="tel:+27664567896">(+27) 66 456 7896</a>
    </div>
    <div class="contact-item">
        <img src="icons/email.png" alt="Email Icon">
        <a href="mailto:info@connecta.com">info@connecta.com</a>
    </div>
</div>


    <!-- Right side (auth buttons) -->
    <div class="right-items">
        <a href="login.php" class="btn-login">Login</a>
        <a href="signup.php" class="signup-link">Sign Up</a>
    </div>
</div>


<!-- Home Section -->
<section id="home">
  <!-- Navigation -->
  <nav class="navbar">
    <div class="logo">
      <img src="icons/logo.png" alt="Logo">
    </div>

    <div class="menu-toggle" onclick="document.querySelector('.nav-links').classList.toggle('show')">
      ☰
    </div>

    <ul class="nav-links">
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#about">About Us</a></li>
      <li><a href="#contact">Contact Us</a></li>
      <li><a href="be_instructor.php">Become an Instructor</a></li>
    </ul>
  </nav>

  <!-- Hero -->
  <div class="hero-content">
    <h1>Empowering South African Youth Through Education</h1>
    <p>Connecta provides affordable, accessible and high-quality skills development opportunities for youth from all backgrounds.</p>
    <div class="cta-buttons">
      <a href="signup.php" class="btn btn-primary">Enroll Now</a>

    </div>
  </div>

  <!-- Features -->
  <div class="features">
    <div class="feature-card">
      <img src="imgs/teacher.png" alt="Industry Leaders">
      <h3>Our Instructors</h3>
      <p>Learn from experienced professionals</p>
      <a href="#instructors">View Instructors <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="feature-card">
      <img src="imgs/laptop.png" alt="Online Learning">
      <h3>Learn Online</h3>
      <p>Access courses anytime, anywhere</p>
      <a href="#courses">Browse Catalog <i class="fas fa-arrow-right"></i></a>
    </div>

</section>

<!-------------------------Collaborators  Section------------------------ -->
 <section class="partners">
  <h2>
    We collaborate with <span class="highlight">4 leading companies</span>
  </h2>
</section>

</div>
  <div class="logo-scroll">
    <div class="logo-track">
    <img src="imgs/zoom.png" alt="Logo 1">
    <img src="imgs/google.png" alt="Logo 2">
    <img src="imgs/slack.png" alt="Logo 3">
 
    

    <img src="imgs/zoom.png" alt="Logo 1">
    <img src="imgs/google.png" alt="Logo 2">
    <img src="imgs/slack.png" alt="Logo 3">


    <img src="imgs/zoom.png" alt="Logo 1">
    <img src="imgs/google.png" alt="Logo 2">
    <img src="imgs/slack.png" alt="Logo 3">
    <img src="imgs/ibm.png" alt="Logo 5">

    <img src="imgs/zoom.png" alt="Logo 1">
    <img src="imgs/google.png" alt="Logo 2">
    <img src="imgs/slack.png" alt="Logo 3">
    <img src="imgs/ibm.png" alt="Logo 5">
    </div>
  </div>
</section>
<!--
<!-- Courses Section -->
<section id="courses">
    <div class="section-title">
        <h2><span class="highlight">Co</span>urse Catalog</h2>
        <p>Browse our wide range of courses designed to empower you with valuable skills</p>
    </div>
    <?php include 'catalog.php'; ?>



<section id="about">
  <div class="section-title">
    <h2><span class="highlight">Ab</span>out Connecta</h2>
    <p>Empowering South African youth through inclusive education</p>
  </div>

  <div class="about-content">
    <div class="about-img">
      <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1471&q=80" alt="Connecta Team">
    </div>

    <div class="about-text">
      <h2>Inclusive Learning for All</h2>
      <p>Connecta is a purpose-driven learning platform built to uplift South African youth—especially those from rural and underserved communities. We offer affordable, accessible, and high-quality skills development programs tailored to real-world needs.</p>
      <p>We believe education unlocks potential and creates opportunity. That’s why our platform bridges the gap between traditional schooling and the practical skills demanded by today’s job market.</p>
      <p>Our courses are designed to be immediately applicable—whether you're seeking employment, launching a business, or simply building confidence in your future.</p>
    </div>
  </div>
</section>
<!-- ------------------Leaders section----------------- -->

<section class="instructors-section" id="instructors">
  <h2 class="section-title"><span class="highlight">Me</span>et Our Instructors</h2>

  <div class="cards-container">
    <!-- Instructor 1 -->
    <div class="instructor-card">
      <img src="imgs/thandi.jpg" alt="Dr. Thandi Mokoena" class="instructor-img" />
      <h3>Dr. Thandi Mokoena</h3>
      <p><strong>Modules:</strong></p>
      <ul>
        <li>Entrepreneurship & Innovation</li>
        <li>Business Communication</li>
      </ul>
    </div>

    <!-- Instructor 2 -->
    <div class="instructor-card">
      <img src="imgs/Dimpho.jpg" alt="Mr. Dimpho Dlamini" class="instructor-img" />
      <h3>Mr. Dimpho Dlamini</h3>
      <p><strong>Modules:</strong></p>
      <ul>
        <li>Web Development</li>
        <li>UI/UX Design</li>
      </ul>
    </div>

    <!-- Instructor 3 -->
    <div class="instructor-card">
      <img src="imgs/lerato.jpg" alt="Ms. Lerato Nkosi" class="instructor-img" />
      <h3>Ms. Lerato Nkosi</h3>
      <p><strong>Modules:</strong></p>
      <ul>
        <li>Digital Marketing</li>
        <li>Content Strategy</li>
      </ul>
    </div>

    <!-- Instructor 4 -->
    <div class="instructor-card">
      <img src="imgs/sipho.jpg" alt="Prof. Sipho Mahlangu" class="instructor-img" />
      <h3>Prof. Sipho Mahlangu</h3>
      <p><strong>Modules:</strong></p>
      <ul>
        <li>Data Analytics</li>
        <li>Python Programming</li>
      </ul>
    </div>
  </div>
</section>
    <!-------------- Contact Us Section ------------------->
    <section id="contact">
    <div class="contact-form">
    <h3><span class="highlight">Co</span>ntact Us</h3>
    
    <?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contactSubmit'])) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $msg = $_POST['message'] ?? '';

    if ($name && $email && $subject && $msg) {
        $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $subject, $msg);

        if ($stmt->execute()) {
            $message = "✅ Message sent successfully!";
        } else {
            $message = "❌ Failed to send message. Please try again.";
        }

        $stmt->close();
    } else {
        $message = "⚠️ All fields are required.";
    }
}
?>

    <form method="POST">
        <div class="form-group">
            <label>Your Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone">
        </div>
        <div class="form-group">
            <label>Subject</label>
            <input type="text" name="subject" required>
        </div>
        <div class="form-group">
            <label>Message</label>
            <textarea name="message" required></textarea>
        </div>
        <button type="submit" name="contactSubmit" class="submit-btn">Send Message</button>
    </form>
</div>
    </section>  
<!-- -------------Footer section --------------- -->
<footer>
  <div class="footer-content">
    
    <!-- Left: Logo + Newsletter + Social -->
    <div class="footer-left">
      <div class="footer-logo-subscribe">
        <img src="icons/logo.png" alt="Connecta Logo" class="footer-logo-img">
      </div>

   <!-- Social Icons -->
<div class="social-icons">
  <a href="https://facebook.com/yourpage" target="_blank">
    <img src="icons/facebook.png" alt="Facebook" class="social-icon">
  </a>
  <a href="https://twitter.com/yourpage" target="_blank">
    <img src="icons/twitter.png" alt="Twitter/X" class="social-icon">
  </a>
  <a href="https://linkedin.com/yourpage" target="_blank">
    <img src="icons/linkedin.png" alt="LinkedIn" class="social-icon">
  </a>
</div>


    <!-- Middle: Company Links -->
    <div class="footer-middle">
      <h3>Company</h3>
      <ul class="footer-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#about">About Us</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="#">Become an Instructor</a></li>
        <li><a href="#">Terms of Service</a></li>
      </ul>
    </div>

   <!-- Right: Contact Info -->
<div class="footer-right">
  <div class="footer-contact">
    <p>
      <img src="icons/location.png" alt="Location" class="footer-icon">
      123 Youth Empowerment Street, Kimberley
    </p>
    <p>
      <img src="icons/phone.png" alt="Phone" class="footer-icon">
      +27 82 123 4567
    </p>
    <p>
      <img src="icons/email.png" alt="Email" class="footer-icon">
      support@connecta.co.za
    </p>
  </div>
</div>


   <div class="footer-bottom">
    <p>© 2025 Connecta. All rights reserved.</p>
  </div>
</footer>


        
       


    
</body>
</html>