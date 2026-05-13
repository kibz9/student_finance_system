<?php
session_start();
include 'db.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view_transactions.php");
    exit();
}

// Correct field names from the form
$transaction_id = intval($_POST['id']);       // changed from transaction_id
$user_id        = intval($_SESSION['user_id']);

$description = trim($_POST['description']);
$amount      = floatval($_POST['amount']);
$type        = $_POST['type'];                // Income / Expense
$date        = $_POST['created_at'];          // changed from creates_at

// Validate type (match your table enum)
if ($type !== "Income" && $type !== "Expense") {
    die("Invalid type.");
}

// Validate date format (works for datetime-local)
if (!strtotime($date)) {
    die("Invalid date.");
}

// Prepare update query with correct column names
$stmt = $conn->prepare("
    UPDATE transactions
    SET description = ?, amount = ?, type = ?, created_at = ?
    WHERE id = ? AND user_id = ?
");

$stmt->bind_param(
    "sdssii",
    $description,
    $amount,
    $type,
    $date,
    $transaction_id,
    $user_id
);

if ($stmt->execute()) {
    header("Location: view_transactions.php?msg=updated");
    exit();
} else {
    die("Error updating: " . $conn->error);
}
?>