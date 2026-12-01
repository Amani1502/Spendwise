<?php /** @var string $pageTitle */ $user = $user ?? null; $flash = flash(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'SpendWise') ?> · SpendWise</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="dashboard.php">💸 Spend<b>Wise</b></a>
  <?php if ($user): ?>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="expenses.php">Expenses</a>
    <a href="expense_form.php" class="btn small">+ Add</a>
    <span class="who">Hi, <?= e(explode(' ', $user['name'])[0]) ?></span>
    <a href="logout.php">Logout</a>
  </nav>
  <?php endif; ?>
</header>
<main class="container">
<?php if ($flash): ?><div class="alert <?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif; ?>
