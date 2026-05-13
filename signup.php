<?php
// signup.php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit();
}
$fullname = trim($_POST['fullname']);
$email = trim($_POST['email']);
$password = $_POST['password'];

if (!$fullname || !$email || !$password) {
    header("Location: index.html?error=Fill+all+fields");
    exit();
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $fullname, $email, $hash);
if ($stmt->execute()) {
    header("Location: index.html?signup_success=Account+created,+please+login");
    exit();
} else {
    header("Location: index.html?error=Email+may+already+exist");
    exit();
}
?>