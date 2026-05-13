<?php
session_start();
include 'db.php';

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

// Ensure transaction ID is provided
if (!isset($_GET['id'])) {
    header("Location: view_transaction.php");
    exit();
}

$id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Fetch transaction belonging to this user
$stmt = $conn->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();

// If transaction does not exist OR does not belong to user → redirect
if ($res->num_rows !== 1) {
    header("Location: view_transaction.php");
    exit();
}

$t = $res->fetch_assoc();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Transaction</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .edit-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 25px;
            background: #071020;
            color: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px #0004;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 6px 0 14px 0;
            border-radius: 6px;
            border: none;
            background: #0e1a2b;
            color: #fff;
        }
        button {
            padding: 10px 20px;
            background: #0d6efd;
            border: none;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
        }
        button:hover {
            background: #0b5ed7;
        }
        a.cancel-btn {
            color: #ddd;
            margin-left: 10px;
        }
        h3 {
            margin-bottom: 20px;
        }
    </style>

</head>
<body>

<div class="edit-container">
    <h3>Edit Transaction</h3>

    <form action="edit_transaction_process.php" method="POST">

        <!-- FIXED: Use correct column name "id" -->
        <input type="hidden" name="id" value="<?php echo intval($t['id']); ?>">

        <label>Description</label>
        <!-- FIXED: database column is 'description' -->
        <input 
            name="description" 
            value="<?php echo htmlspecialchars($t['description']); ?>" 
            required
        >

        <label>Amount</label>
        <input 
            name="amount" 
            type="number" 
            step="0.01"
            value="<?php echo htmlspecialchars($t['amount']); ?>" 
            required
        >

        <label>Type</label>
        <select name="type" required>
            <option value="income"  <?php if($t['type'] == 'income')  echo 'selected'; ?>>Income</option>
            <option value="expense" <?php if($t['type'] == 'expense') echo 'selected'; ?>>Expense</option>
        </select>

        <label>Date</label>
        <!-- FIXED: database column is 'creates_at' -->
        <input 
            name="date" 
            type="date" 
            value="<?php echo htmlspecialchars(substr($t['creates_at'], 0, 10)); ?>" 
            required
        >

        <button type="submit">Update</button>
        <a href="view_transaction.php" class="cancel-btn">Cancel</a>
    </form>
</div>

</body>
</html>