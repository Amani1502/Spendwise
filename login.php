<?php
require_once 'includes/functions.php';
$pageTitle = 'Log in'; $error = '';
if (!empty($_SESSION['uid'])) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('SELECT id, password FROM users WHERE email = ?');
    $st->execute([strtolower(trim($_POST['email'] ?? ''))]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id'];
        redirect('dashboard.php');
    }
    $error = 'Wrong email or password.';
}
include 'includes/header.php';
?>
<div class="auth-card">
  <h1>Welcome back</h1>
  <?php if ($error): ?><div class="alert bad"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Email<input type="email" name="email" required></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="btn block">Log in</button>
  </form>
  <p class="muted center">New here? <a href="register.php">Create an account</a></p>
</div>
<?php include 'includes/footer.php'; ?>
