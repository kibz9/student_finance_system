<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

include 'db.php';
$user_id = $_SESSION['user_id'];

// Fetch transactions
$stmt = $conn->prepare("
    SELECT id, description, amount, type, created_at
    FROM transactions
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

// Success/Error Messages
$msg = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == "deleted") $msg = "Transaction deleted successfully.";
    elseif ($_GET['msg'] == "updated") $msg = "Transaction updated.";
    elseif ($_GET['msg'] == "added") $msg = "Transaction added.";
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Your Transactions</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div style="max-width:900px;margin:30px auto;">
<h2>Your Transactions</h2>

<?php if ($msg != ""): ?>
    <div style="background:#0a2a12;color:#8aff9b;padding:10px;border-radius:5px;margin-bottom:15px;">
        <?php echo $msg; ?>
    </div>
<?php endif; ?>

<table border="1" cellpadding="8"
       style="width:100%;background:#071020;border-collapse:collapse;color:#fff;">
    <tr>
        <th>Description</th>
        <th>Amount</th>
        <th>Type</th>
        <th>Date</th>
        <th>Action</th>
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($r['description']); ?></td>
        <td><?php echo number_format($r['amount'], 2); ?></td>
        <td><?php echo htmlspecialchars($r['type']); ?></td>
        <td><?php echo htmlspecialchars($r['created_at']); ?></td>

        <td>
            <!-- Correct parameter names matching your edit/delete files -->
            <a href="edit_transaction.php?id=<?php echo $r['id']; ?>">Edit</a> |
            <a href="delete_transaction.php?transaction_id=<?php echo $r['id']; ?>"
               onclick="return confirm('Are you sure you want to delete this transaction?');">
               Delete
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<p><a href="dashboard.php">⬅ Back to Dashboard</a></p>
</div>
</body>
</html>