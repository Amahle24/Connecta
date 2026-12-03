         
            // Instructor Modal Functionality
const instructorModal = document.getElementById('instructorModal');
const closeInstructorModal = document.querySelector('.close-instructor-modal');
const instructorForm = document.getElementById('instructorForm');
const becomeInstructorLinks = document.querySelectorAll('a[href="#become-instructor"]');

// Open modal when clicking Become an Instructor links
becomeInstructorLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        instructorModal.style.display = 'flex';
    });
});

// Close modal when clicking X button
closeInstructorModal.addEventListener('click', function() {
    instructorModal.style.display = 'none';
});

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    if (event.target === instructorModal) {
        instructorModal.style.display = 'none';
    }
});

// Handle form submission
instructorForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Here you would typically send the form data to your server
    // For demonstration, we'll just show an alert
    alert('Thank you for your application! We will review your information and get back to you soon.');
    
    // Reset form and close modal
    this.reset();
    instructorModal.style.display = 'none';
});


        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Sticky navigation
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
            } else {
                navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
            }
        });
        
       



        // Add this new JavaScript for the enrollment modal
        const enrollmentModal = document.getElementById('enrollmentModal');
        const closeEnrollmentModal = document.querySelector('.close-enrollment-modal');
        const courseTitleElement = document.getElementById('courseTitle');
        const enrollmentForm = document.querySelector('.enrollment-form');
        
        // Update the existing enrollButtons click handler
        const enrollButtons = document.querySelectorAll('.enroll-btn');
        enrollButtons.forEach(button => {
            button.addEventListener('click', function() {
                const courseTitle = this.parentElement.querySelector('h3').textContent;
                courseTitleElement.textContent = courseTitle;
                enrollmentModal.style.display = 'flex';
            });
        });
        
        // Close modal when clicking X button
        closeEnrollmentModal.addEventListener('click', function() {
            enrollmentModal.style.display = 'none';
        });
        
        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target === enrollmentModal) {
                enrollmentModal.style.display = 'none';
            }
        });
        
        // Handle form submission
        enrollmentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your enrollment! We will contact you shortly with further details.');
            enrollmentForm.reset();
            enrollmentModal.style.display = 'none';
        });
        
        // Contact form submission
        const contactForm = document.querySelector('.contact-form form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Thank you for your message! We will get back to you soon.');
                this.reset();
            });
        }