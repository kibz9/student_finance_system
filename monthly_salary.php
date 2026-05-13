<?php
session_start();
include 'db.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(['labels'=>[], 'balances'=>[]]); exit(); }
$user_id = $_SESSION['user_id'];

$rows = [];
$labels = [];
$balances = [];

// last 6 months
for($i=5;$i>=0;$i--){
    $m = date('Y-m', strtotime("-$i months"));
    $labels[] = date('M Y', strtotime($m.'-01'));
    // income for month
    $incQ = $conn->query("SELECT COALESCE(SUM(amount),0) AS s FROM transactions WHERE user_id=$user_id AND type='income' AND DATE_FORMAT(date, '%Y-%m') = '$m'");
    $expQ = $conn->query("SELECT COALESCE(SUM(amount),0) AS s FROM transactions WHERE user_id=$user_id AND type='expense' AND DATE_FORMAT(date, '%Y-%m') = '$m'");
    $inc = (float)$incQ->fetch_assoc()['s'];
    $exp = (float)$expQ->fetch_assoc()['s'];
    $balances[] = $inc - $exp;
}
echo json_encode(['labels'=>$labels,'balances'=>$balances]);