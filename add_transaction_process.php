<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { 
    header("Location: index.html"); 
    exit(); 
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
    header("Location: dashboard.php"); 
    exit(); 
}

$user_id = (int)$_SESSION['user_id'];
$description = trim($_POST['description']);
$amount = floatval($_POST['amount']);
$type = ucfirst(strtolower(trim($_POST['type']))); // converts 'income' → 'Income'

if (!$description || !$amount || !in_array($type, ['Income', 'Expense'])) {
    header("Location: dashboard.php?error=Fill+all+fields+correctly");
    exit();
}

// Prepare insert statement
$stmt = $conn->prepare("INSERT INTO transactions (user_id, description, amount, type) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isds", $user_id, $description, $amount, $type);

if ($stmt->execute()) {
    header("Location: dashboard.php?msg=added");
    exit();
} else {
    die("Database Error: " . $conn->error);
}
?>