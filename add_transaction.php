<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$desc = $_POST["description"];
$amount = $_POST["amount"];
$type = $_POST["type"];
$user_id = $_SESSION["user_id"];

$sql = "INSERT INTO transactions (user_id, description, amount, type)
        VALUES ('$user_id', '$desc', '$amount', '$type')";

if ($conn->query($sql)) {
    header("Location: dashboard.php");
} else {
    echo "Error: " . $conn->error;
}
?>