<?php
require_once 'includes/functions.php';
$pageTitle = 'Create account'; $errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name  = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';

    if (mb_strlen($name) < 2)                       $errors[] = 'Please enter your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($pass) < 6)                          $errors[] = 'Password must be at least 6 characters.';

    if (!$errors) {
        $st = db()->prepare('SELECT 1 FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $errors[] = 'That email is already registered.';
        } else {
            db()->prepare('INSERT INTO users (name, email, password) VALUES (?,?,?)')
                ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)db()->lastInsertId();
            flash('Welcome to SpendWise! Set a monthly budget on the dashboard.');
            redirect('dashboard.php');
        }
    }
}
include 'includes/header.php';
?>
<div class="auth-card">
  <h1>Create your account</h1>
  <?php foreach ($errors as $er): ?><div class="alert bad"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <label>Full name<input name="name" required value="<?= e($_POST['name'] ?? '') ?>"></label>
    <label>Email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Password<input type="password" name="password" required minlength="6"></label>
    <button class="btn block">Sign up</button>
  </form>
  <p class="muted center">Already have an account? <a href="login.php">Log in</a></p>
</div>
<?php include 'includes/footer.php'; ?>
