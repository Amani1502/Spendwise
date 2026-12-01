<?php
require_once 'includes/functions.php';
$user = require_login();
$uid = (int)$user['id'];

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    csrf_check();
    db()->prepare('DELETE FROM expenses WHERE id = ? AND user_id = ?')->execute([(int)$_POST['delete'], $uid]);
    flash('Expense deleted.');
    redirect('expenses.php?' . http_build_query(array_filter(['month' => $_POST['month'] ?? '', 'cat' => $_POST['cat'] ?? '', 'q' => $_POST['q'] ?? ''])));
}

$month = $_GET['month'] ?? date('Y-m');
$month = ($month === 'all') ? 'all' : valid_month($month);
$cat   = (int)($_GET['cat'] ?? 0);
$q     = trim($_GET['q'] ?? '');

$where = ['e.user_id = ?']; $args = [$uid];
if ($month !== 'all') { $where[] = 'e.spent_on BETWEEN ? AND ?'; $args[] = "$month-01"; $args[] = date('Y-m-t', strtotime("$month-01")); }
if ($cat)  { $where[] = 'e.category_id = ?'; $args[] = $cat; }
if ($q !== '') { $where[] = '(e.title LIKE ? OR e.note LIKE ?)'; $args[] = "%$q%"; $args[] = "%$q%"; }

// CSV export reuses the same filters
$sql = 'SELECT e.*, c.name AS cat, c.icon, c.color FROM expenses e JOIN categories c ON c.id = e.category_id
        WHERE ' . implode(' AND ', $where) . ' ORDER BY e.spent_on DESC, e.id DESC';
$st = db()->prepare($sql); $st->execute($args); $rows = $st->fetchAll();

if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="spendwise-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Date', 'Title', 'Category', 'Amount', 'Note']);
    foreach ($rows as $r) fputcsv($out, [$r['spent_on'], $r['title'], $r['cat'], $r['amount'], $r['note']]);
    exit;
}

$total = array_sum(array_column($rows, 'amount'));
$pageTitle = 'Expenses';
include 'includes/header.php';
$qs = http_build_query(array_filter(['month' => $month, 'cat' => $cat, 'q' => $q, 'export' => 1]));
?>
<div class="page-head"><h1>Expenses</h1><a class="btn small" href="expense_form.php">+ Add expense</a></div>

<form method="get" class="card filters">
  <label>Month <input type="month" name="month" value="<?= $month === 'all' ? '' : e($month) ?>"></label>
  <label>Category
    <select name="cat"><option value="0">All</option>
      <?php foreach (categories() as $c): ?><option value="<?= $c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['icon'] . ' ' . $c['name']) ?></option><?php endforeach; ?>
    </select></label>
  <label>Search <input name="q" value="<?= e($q) ?>" placeholder="title or note"></label>
  <button class="btn small">Filter</button>
  <a class="btn small ghost" href="expenses.php?month=all">All time</a>
  <a class="btn small ghost" href="expenses.php?<?= e($qs) ?>">⬇ CSV</a>
</form>

<div class="card">
  <p class="muted"><?= count($rows) ?> expense(s) · Total <b><?= money($total) ?></b></p>
  <?php if (!$rows): ?><p class="muted">No expenses found.</p><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Date</th><th>Title</th><th>Category</th><th class="r">Amount</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e(date('d M Y', strtotime($r['spent_on']))) ?></td>
        <td><b><?= e($r['title']) ?></b><?php if ($r['note']): ?><small><?= e($r['note']) ?></small><?php endif; ?></td>
        <td><span class="pill" style="background:<?= e($r['color']) ?>22;color:<?= e($r['color']) ?>"><?= e($r['icon'] . ' ' . $r['cat']) ?></span></td>
        <td class="r"><?= money($r['amount']) ?></td>
        <td class="r actions">
          <a href="expense_form.php?id=<?= (int)$r['id'] ?>">Edit</a>
          <form method="post" onsubmit="return confirm('Delete this expense?')">
            <?= csrf_field() ?><input type="hidden" name="delete" value="<?= (int)$r['id'] ?>">
            <input type="hidden" name="month" value="<?= e($month) ?>"><input type="hidden" name="cat" value="<?= $cat ?>"><input type="hidden" name="q" value="<?= e($q) ?>">
            <button class="link danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
