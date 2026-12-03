document.getElementById('searchInput').addEventListener('keyup', function() {
  const query = this.value.toLowerCase();
  const cards = document.querySelectorAll('.invoice-card');

  cards.forEach(card => {
    const text = card.textContent.toLowerCase();
    card.style.display = text.includes(query) ? 'block' : 'none';
  });
});

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['course_title']);
    $description = htmlspecialchars($_POST['course_description']);
    // Save to DB: INSERT INTO courses (title, description) VALUES (...)
}




