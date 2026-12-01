<?php
require_once __DIR__ . '/db.php';
session_start();

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($n): string { return CURRENCY . number_format((float)$n, 2); }
function redirect(string $to): never { header("Location: $to"); exit; }

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Invalid request token. Go back and try again.');
    }
}

function require_login(): array
{
    if (empty($_SESSION['uid'])) redirect('login.php');
    $st = db()->prepare('SELECT id, name, email, monthly_budget FROM users WHERE id = ?');
    $st->execute([$_SESSION['uid']]);
    $u = $st->fetch();
    if (!$u) { session_destroy(); redirect('login.php'); }
    return $u;
}

function flash(?string $msg = null, string $type = 'ok')
{
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}

function categories(): array { return db()->query('SELECT * FROM categories ORDER BY id')->fetchAll(); }

/** Total spent by a user between two dates (inclusive). */
function total_between(int $uid, string $from, string $to): float
{
    $st = db()->prepare('SELECT COALESCE(SUM(amount),0) FROM expenses WHERE user_id=? AND spent_on BETWEEN ? AND ?');
    $st->execute([$uid, $from, $to]);
    return (float)$st->fetchColumn();
}

/** Spending per category for a month (YYYY-MM). */
function by_category(int $uid, string $month): array
{
    $st = db()->prepare('SELECT c.name, c.color, SUM(e.amount) AS total
        FROM expenses e JOIN categories c ON c.id = e.category_id
        WHERE e.user_id = ? AND e.spent_on BETWEEN ? AND ?
        GROUP BY c.id, c.name, c.color ORDER BY total DESC');
    $st->execute([$uid, "$month-01", date('Y-m-t', strtotime("$month-01"))]);
    return $st->fetchAll();
}

/** Last N months totals, oldest first (aggregated in PHP so it works on any DB). */
function monthly_totals(int $uid, int $n = 6): array
{
    $out = [];
    for ($i = $n - 1; $i >= 0; $i--) $out[date('Y-m', strtotime("first day of -$i month"))] = 0.0;
    $st = db()->prepare('SELECT spent_on, amount FROM expenses WHERE user_id=? AND spent_on >= ?');
    $st->execute([$uid, array_key_first($out) . '-01']);
    foreach ($st as $r) { $k = substr($r['spent_on'], 0, 7); if (isset($out[$k])) $out[$k] += (float)$r['amount']; }
    return $out;
}

function valid_month(?string $m): string
{
    return ($m && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $m)) ? $m : date('Y-m');
}
