<?php
require_once 'includes/functions.php';
$user = require_login();
$uid = (int)$user['id'];
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$errors = [];
$exp = ['title' => '', 'amount' => '', 'category_id' => '', 'spent_on' => date('Y-m-d'), 'note' => ''];

if ($id) {
    $st = db()->prepare('SELECT * FROM expenses WHERE id = ? AND user_id = ?');
    $st->execute([$id, $uid]);
    $exp = $st->fetch() ?: redirect('expenses.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $exp = [
        'title'       => trim($_POST['title'] ?? ''),
        'amount'      => $_POST['amount'] ?? '',
        'category_id' => (int)($_POST['category_id'] ?? 0),
        'spent_on'    => $_POST['spent_on'] ?? '',
        'note'        => trim($_POST['note'] ?? ''),
    ];
    if ($exp['title'] === '')                              $errors[] = 'Title is required.';
    if (!is_numeric($exp['amount']) || $exp['amount'] <= 0) $errors[] = 'Enter a valid amount greater than 0.';
    if (!$exp['category_id'])                              $errors[] = 'Choose a category.';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $exp['spent_on']) || !strtotime($exp['spent_on'])) $errors[] = 'Choose a valid date.';

    if (!$errors) {
        $p = [$exp['category_id'], $exp['title'], round((float)$exp['amount'], 2), $exp['spent_on'], $exp['note'] ?: null];
        if ($id) {
            db()->prepare('UPDATE expenses SET category_id=?, title=?, amount=?, spent_on=?, note=? WHERE id=? AND user_id=?')
                ->execute([...$p, $id, $uid]);
            flash('Expense updated.');
        } else {
            db()->prepare('INSERT INTO expenses (category_id, title, amount, spent_on, note, user_id) VALUES (?,?,?,?,?,?)')
                ->execute([...$p, $uid]);
            flash('Expense added.');
        }
        redirect('expenses.php');
    }
}
$pageTitle = $id ? 'Edit expense' : 'Add expense';
include 'includes/header.php';
?>
<div class="auth-card wide">
  <h1><?= $id ? 'Edit expense' : 'Add expense' ?></h1>
  <?php foreach ($errors as $er): ?><div class="alert bad"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
    <label>Title<input name="title" required maxlength="120" value="<?= e($exp['title']) ?>" placeholder="e.g. Lunch with friends"></label>
    <div class="row">
      <label>Amount (<?= CURRENCY ?>)<input type="number" name="amount" step="0.01" min="0.01" required value="<?= e($exp['amount']) ?>"></label>
      <label>Date<input type="date" name="spent_on" required value="<?= e($exp['spent_on']) ?>"></label>
    </div>
    <label>Category</label>
    <div class="cat-pick">
      <?php foreach (categories() as $c): ?>
        <label class="cat"><input type="radio" name="category_id" value="<?= $c['id'] ?>" <?= (int)$exp['category_id'] === (int)$c['id'] ? 'checked' : '' ?>>
          <span style="--c:<?= e($c['color']) ?>"><?= e($c['icon']) ?><br><?= e($c['name']) ?></span></label>
      <?php endforeach; ?>
    </div>
    <label>Note (optional)<input name="note" maxlength="255" value="<?= e($exp['note']) ?>"></label>
    <div class="row"><button class="btn">Save</button><a class="btn ghost" href="expenses.php">Cancel</a></div>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
