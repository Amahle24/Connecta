<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['questions'])) {
    foreach ($_POST['questions'] as $index => $q) {
        $text = htmlspecialchars($q['text']);
        $options = array_map('htmlspecialchars', $q['options']);
        $correct = intval($q['correct']);
        $explanation = htmlspecialchars($q['explanation'] ?? '');

        // Example DB logic
        // $stmt = $pdo->prepare("INSERT INTO course_questions (course_id, question_text, options_json, correct_index, explanation) VALUES (?, ?, ?, ?, ?)");
        // $stmt->execute([$course_id, $text, json_encode($options), $correct, $explanation]);
    }

    echo "Questions saved successfully.";
}
?>