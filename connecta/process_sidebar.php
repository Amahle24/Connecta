<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visibility = $_POST['visibility'] ?? 'public';
    $author = htmlspecialchars($_POST['author'] ?? '');
    $selected_categories = $_POST['categories'] ?? [];

    // Convert categories to comma-separated string or store as JSON
    $category_string = implode(',', array_map('htmlspecialchars', $selected_categories));

    // Example DB logic
    // $stmt = $pdo->prepare("INSERT INTO course_meta (visibility, author, categories) VALUES (?, ?, ?)");
    // $stmt->execute([$visibility, $author, $category_string]);

    echo "Course metadata saved.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tags_raw = $_POST['tags'] ?? '';
    $tags_array = array_map('trim', explode(',', $tags_raw));
    $clean_tags = array_filter($tags_array, fn($tag) => !empty($tag));
    $tags_string = implode(',', array_map('htmlspecialchars', $clean_tags));

    // Handle featured image upload
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $image_path = 'uploads/featured/' . basename($_FILES['featured_image']['name']);
        move_uploaded_file($_FILES['featured_image']['tmp_name'], $image_path);
    }

    // Example DB logic
    // $stmt = $pdo->prepare("INSERT INTO course_meta (tags, featured_image) VALUES (?, ?)");
    // $stmt->execute([$tags_string, $image_path ?? null]);

    echo "Tags and featured image saved.";
}

?>