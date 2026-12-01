<?php
require_once 'includes/functions.php';
$user = require_login();
$uid = (int)$user['id'];

// Save monthly budget
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $b = max(0, (float)($_POST['budget'] ?? 0));
    db()->prepare('UPDATE users SET monthly_budget = ? WHERE id = ?')->execute([$b, $uid]);
    flash('Monthly budget updated.');
    redirect('dashboard.php');
}

$month   = valid_month($_GET['month'] ?? null);
$from    = "$month-01";
$to      = date('Y-m-t', strtotime($from));
$spent   = total_between($uid, $from, $to);
$budget  = (float)$user['monthly_budget'];
$pct     = $budget > 0 ? min(100, round($spent / $budget * 100)) : 0;
$left    = $budget - $spent;
$cats    = by_category($uid, $month);
$cnt = db()->prepare('SELECT COUNT(*) FROM expenses WHERE user_id=? AND spent_on BETWEEN ? AND ?');
$cnt->execute([$uid, $from, $to]);
$count = (int)$cnt->fetchColumn();
$trend   = monthly_totals($uid, 6);

$st = db()->prepare('SELECT e.*, c.name AS cat, c.icon, c.color FROM expenses e
    JOIN categories c ON c.id = e.category_id WHERE e.user_id = ? ORDER BY e.spent_on DESC, e.id DESC LIMIT 5');
$st->execute([$uid]);
$recent = $st->fetchAll();

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>
<div class="page-head">
  <h1>Dashboard</h1>
  <form method="get"><input type="month" name="month" value="<?= e($month) ?>" onchange="this.form.submit()"></form>
</div>

<section class="cards">
  <div class="card stat"><span>Spent in <?= e(date('M Y', strtotime($from))) ?></span><b><?= money($spent) ?></b></div>
  <div class="card stat"><span>Monthly budget</span><b><?= $budget > 0 ? money($budget) : '—' ?></b></div>
  <div class="card stat <?= $budget > 0 && $left < 0 ? 'over' : '' ?>">
    <span><?= $left < 0 && $budget > 0 ? 'Over budget by' : 'Remaining' ?></span>
    <b><?= $budget > 0 ? money(abs($left)) : '—' ?></b>
  </div>
  <div class="card stat"><span>Transactions</span><b><?= $count ?></b></div>
</section>

<section class="card">
  <form method="post" class="budget-form">
    <?= csrf_field() ?>
    <label>Set monthly budget (<?= CURRENCY ?>)
      <input type="number" name="budget" min="0" step="100" value="<?= e($budget) ?>"></label>
    <button class="btn small">Save</button>
  </form>
  <?php if ($budget > 0): ?>
    <div class="bar"><i class="<?= $pct >= 100 ? 'danger' : ($pct >= 80 ? 'warn' : '') ?>" style="width:<?= $pct ?>%"></i></div>
    <p class="muted"><?= $pct ?>% of budget used<?= $pct >= 80 ? ' — ⚠️ careful!' : '' ?></p>
  <?php endif; ?>
</section>

<section class="grid2">
  <div class="card"><h2>Spending by category</h2>
    <?php if ($cats): ?><canvas id="catChart" height="220"></canvas>
    <?php else: ?><p class="muted">No expenses this month yet.</p><?php endif; ?>
  </div>
  <div class="card"><h2>Last 6 months</h2><canvas id="trendChart" height="220"></canvas></div>
</section>

<section class="card">
  <div class="page-head"><h2>Recent expenses</h2><a href="expenses.php">View all →</a></div>
  <?php if (!$recent): ?><p class="muted">Nothing yet. <a href="expense_form.php">Add your first expense</a>.</p><?php endif; ?>
  <ul class="list">
    <?php foreach ($recent as $r): ?>
    <li><span class="dot" style="background:<?= e($r['color']) ?>"><?= e($r['icon']) ?></span>
      <div><b><?= e($r['title']) ?></b><small><?= e($r['cat']) ?> · <?= e(date('d M Y', strtotime($r['spent_on']))) ?></small></div>
      <strong><?= money($r['amount']) ?></strong></li>
    <?php endforeach; ?>
  </ul>
</section>

<script>
  window.SPENDWISE = {
    cat:   <?= json_encode(['labels' => array_column($cats, 'name'), 'data' => array_map('floatval', array_column($cats, 'total')), 'colors' => array_column($cats, 'color')]) ?>,
    trend: <?= json_encode(['labels' => array_map(fn($m) => date('M', strtotime("$m-01")), array_keys($trend)), 'data' => array_values($trend)]) ?>
  };
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<?php include 'includes/footer.php'; ?>
