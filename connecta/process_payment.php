<?php
include 'db.php'; // your DB connection file

$student_id = $_POST['student_id'];
$amount = $_POST['amount'];
$payment_method = $_POST['payment_method'];
$issued_date = date('Y-m-d');

$sql = "INSERT INTO invoices (student_id, amount, due_date, status, issued_date)
        VALUES (?, ?, ?, 'paid', ?)";

$stmt = $conn->prepare($sql);
$due_date = $issued_date; // or set a future date
$stmt->bind_param("idss", $student_id, $amount, $due_date, $issued_date);

if ($stmt->execute()) {
    echo "Payment recorded successfully!";
} else {
    echo "Error: " . $stmt->error;
}
?>