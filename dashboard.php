<?php
session_start();
include "db.php";

// require login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.html?login_error=Please+login');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// fetch fullname from session or database
$fullname = $_SESSION['fullname'] ?? "User";

// recent transactions
$tstmt = $conn->prepare("SELECT id, description, amount, type, created_at 
                         FROM transactions 
                         WHERE user_id = ? 
                         ORDER BY created_at DESC 
                         LIMIT 12");
$tstmt->bind_param("i", $user_id);
$tstmt->execute();
$tres = $tstmt->get_result();
$recent = [];
while ($r = $tres->fetch_assoc()) $recent[] = $r;

// totals
$allStmt = $conn->prepare("SELECT amount, type FROM transactions WHERE user_id = ?");
$allStmt->bind_param("i", $user_id);
$allStmt->execute();
$allRes = $allStmt->get_result();

$total_income = 0;
$total_expense = 0;

while ($r = $allRes->fetch_assoc()) {
    $amt = (float)$r['amount'];
    if (strtolower($r['type']) === 'income') $total_income += $amt;
    else $total_expense += $amt;
}

$balance = $total_income - $total_expense;

// monthly trend
$months = [];
$income_by_month = [];
$expense_by_month = [];

for ($i = 5; $i >= 0; $i--) {
    $m = date('Y-m', strtotime("-{$i} months"));
    $months[] = $m;
    $income_by_month[$m] = 0;
    $expense_by_month[$m] = 0;
}

$trendStmt = $conn->prepare("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as mon, type, SUM(amount) as total
    FROM transactions
    WHERE user_id = ? 
      AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY mon, type 
    ORDER BY mon ASC
");
$trendStmt->bind_param("i", $user_id);
$trendStmt->execute();
$trendRes = $trendStmt->get_result();

while ($r = $trendRes->fetch_assoc()) {
    $mon = $r['mon'];
    if (strtolower($r['type']) === 'income') $income_by_month[$mon] = (float)$r['total'];
    else $expense_by_month[$mon] = (float)$r['total'];
}

$months_js = json_encode(array_values($months));
$income_js = json_encode(array_values($income_by_month));
$expense_js = json_encode(array_values($expense_by_month));
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Dashboard — Student Finance System</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="neon_dashboard.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <aside class="sidebar">
    <div class="brand">
      <div class="logo">💰</div>
      <div class="title">Student Finance</div>
    </div>
    <nav class="nav">
      <a href="dashboard.php" class="nav-link active">Dashboard</a>
      <a href="add_transaction.php" class="nav-link">Add Transaction</a>
      <a href="view_transaction.php" class="nav-link">View Transactions</a>
      <a href="monthly_summary.php" class="nav-link">Monthly Summary</a>
      <a href="profile.php" class="nav-link">Profile</a>
      <a href="logout.php" class="nav-link logout">Logout</a>
    </nav>
    <div class="sidebar-footer">
      <small>Welcome,</small>
      <strong><?php echo htmlspecialchars($fullname); ?></strong>
    </div>
  </aside>

  <main class="main">
    <header class="topbar">
      <div class="welcome">Welcome back, <strong><?php echo htmlspecialchars($fullname); ?></strong></div>
      <button class="btn" onclick="location.href='add_transaction.php'">➕ Add Transaction</button>
    </header>

    <section class="cards">
      <div class="card balance-card">
        <h4>Balance</h4>
        <div class="big">KES <?php echo number_format($balance, 2); ?></div>
        <div class="sub">Income: KES <?php echo number_format($total_income, 2); ?> • Expense: KES <?php echo number_format($total_expense, 2); ?></div>
      </div>

      <div class="card pie-card">
        <h4>Income vs Expense</h4>
        <canvas id="pieChart"></canvas>
      </div>

      <div class="card trend-card">
        <h4>Balance Trend (last 6 months)</h4>
        <canvas id="trendChart"></canvas>
      </div>
    </section>

    <section class="recent-section">
      <div class="recent-left">
        <h3>Recent Transactions</h3>
        <table class="recent-table">
          <thead>
            <tr>
              <th>Description</th>
              <th>Amount</th>
              <th>Type</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent as $tr): ?>
              <tr>
                <td><?php echo htmlspecialchars($tr['description']); ?></td>
                <td>KES <?php echo number_format($tr['amount'], 2); ?></td>
                <td class="<?php echo (strtolower($tr['type'])=='income' ? 'tag-income' : 'tag-expense'); ?>">
                    <?php echo htmlspecialchars($tr['type']); ?>
                </td>
                <td><?php echo htmlspecialchars($tr['created_at']); ?></td>
                <td>
                  <a class="small-btn edit" href="edit_transaction.php?tid=<?php echo $tr['id']; ?>">Edit</a>
                  <a class="small-btn del" href="delete_transaction.php?id=<?php echo $tr['id']; ?>"
                     onclick="return confirm('Delete this transaction?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="recent-right">
        <h3>Quick Add</h3>
        <form id="quickAdd" action="add_transaction_process.php" method="POST" class="quick-add-form">
          <label>Description</label>
          <input name="description" required>
          <label>Amount</label>
          <input name="amount" type="number" step="0.01" required>
          <label>Type</label>
          <select name="type" required>
            <option value="income">Income</option>
            <option value="expense">Expense</option>
          </select>
          <button class="btn" type="submit">Add</button>
        </form>
      </div>
    </section>

    <footer class="footer">&copy; <?php echo date('Y'); ?> Student Finance System — Neon UI</footer>
  </main>

<script>
const months = <?php echo $months_js; ?>;
const incomeData = <?php echo $income_js; ?>;
const expenseData = <?php echo $expense_js; ?>;
// pie chart
new Chart(document.getElementById('pieChart'), {
  type: 'doughnut',
  data: {
    labels: ['Income', 'Expense'],
    datasets: [{
      data: [<?php echo $total_income; ?>, <?php echo $total_expense; ?>],
      backgroundColor: ['#1de9b6', '#ff6b6b']
    }]
  },
  options: { plugins: { legend: { labels: { color:'#cde' } } } }
});
// balance  graph /trend chart 
new Chart(document.getElementById('trendChart'), {
  type: 'line',
  data: {
    labels: months,
    datasets: [
      { label:'Income', data: incomeData, borderColor:'#1de9b6', tension:0.3 },
      { label:'Expense', data: expenseData, borderColor:'#ff6b6b', tension:0.3 }
    ]
  },
  options: {
    plugins: { legend: { labels: { color:'#cde' } } },
    scales: { x: { ticks: { color:'#cde' } }, y: { ticks: { color:'#cde' } } }
  }
});
</script>

</body>
</html>