<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

// Make sure transaction id is provided
if (!isset($_GET['id'])) { // changed from transaction_id to id
    header("Location: view_transactions.php");
    exit();
}

$transaction_id = intval($_GET['id']); // match your table column
$user_id = intval($_SESSION['user_id']);

// Delete only if it belongs to the user
$stmt = $conn->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $transaction_id, $user_id);
$stmt->execute();

// Redirect after action
if ($stmt->affected_rows > 0) {
    header("Location: view_transactions.php?msg=deleted");
} else {
    header("Location: view_transactions.php?msg=not_found");
}
exit();
?>