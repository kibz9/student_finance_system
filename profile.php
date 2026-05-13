<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$user_id = intval($_SESSION['user_id']); // safer

// Fetch user info using correct column names
$stmt = $conn->prepare("SELECT user_id, fullname, email, created_at FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User not found.");
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="color:#fff; background:#02030a; padding:40px;">
    <h2>Profile</h2>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['fullname']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Joined:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>

    <p><a href="dashboard.php">⬅ Back to Dashboard</a></p>
</body>
</html>