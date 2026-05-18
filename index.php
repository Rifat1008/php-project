<?php
require 'config.php';
if (!isLoggedIn()) { header('Location: login.php'); exit(); }

$userId = $_SESSION['user_id'];
$msg    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $amount = floatval($_POST['amount']);
    if ($title && $amount > 0) {
        $stmt = $conn->prepare("INSERT INTO expenses (user_id, title, amount, category, expense_date) VALUES (?,?,?,?,?)");
        $stmt->bind_param('idsss', $userId, $title, $amount, $_POST['category'], $_POST['expense_date']);
        $stmt->execute();
        $msg = "Expense added!";
    }
}

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
    $stmt->bind_param('ii', $_GET['delete'], $userId);
    $stmt->execute();
    $msg = "Expense deleted.";
}

if (isset($_GET['logout'])) { session_destroy(); header('Location: login.php'); exit(); }

$stmt = $conn->prepare("SELECT * FROM expenses WHERE user_id = ? ORDER BY expense_date DESC");
$stmt->bind_param('i', $userId);
$stmt->execute();
$expenses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$total = array_sum(array_column($expenses, 'amount'));
$byCategory = [];
foreach ($expenses as $e) {
    $byCategory[$e['category']] = ($byCategory[$e['category']] ?? 0) + $e['amount'];
}
arsort($byCategory);

$categories = ['Food', 'Transport', 'Shopping', 'Health', 'Entertainment', 'Bills', 'Other'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box wide">

    <div class="header">
        <h1>Expense Tracker</h1>
        <span>Hi, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong> | <a href="?logout">Logout</a></span>
    </div>

    <?= $msg ? "<p class='msg success' id='flash'>".htmlspecialchars($msg)."</p>" : '' ?>

    <div class="stats">
        <div class="stat"><span>৳<?= number_format($total, 2) ?></span>Total Spent</div>
        <div class="stat green"><span><?= count($expenses) ?></span>Entries</div>
        <div class="stat yellow"><span><?= $byCategory ? array_key_first($byCategory) : '—' ?></span>Top Category</div>
    </div>

    <form method="POST" class="add-form">
        <input type="text" name="title" placeholder="Description" required>
        <input type="number" name="amount" placeholder="Amount (৳)" step="0.01" min="0.01" required>
        <select name="category">
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c ?>"><?= $c ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="expense_date" value="<?= date('Y-m-d') ?>" required>
        <button type="submit" name="add">Add</button>
    </form>

    <?php if ($byCategory): ?>
    <div class="cat-summary">
        <?php foreach ($byCategory as $cat => $sum): ?>
            <span class="cat-badge"><?= $cat ?>: <strong>৳<?= number_format($sum, 2) ?></strong></span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (empty($expenses)): ?>
        <p class="empty">No expenses yet. Add one above! 🎉</p>
    <?php else: ?>
        <table class="expense-table">
            <thead>
                <tr><th>Date</th><th>Description</th><th>Category</th><th>Amount</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($expenses as $e): ?>
                <tr>
                    <td><?= htmlspecialchars($e['expense_date']) ?></td>
                    <td><?= htmlspecialchars($e['title']) ?></td>
                    <td><span class="cat-tag"><?= htmlspecialchars($e['category']) ?></span></td>
                    <td class="amount">৳<?= number_format($e['amount'], 2) ?></td>
                    <td><a href="?delete=<?= $e['id'] ?>" class="del-btn" onclick="return confirm('Delete?')">✕</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>
<script src="script.js"></script>
</body>
</html>