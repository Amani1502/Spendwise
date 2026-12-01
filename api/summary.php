<?php
// JSON API: GET api/summary.php?month=2026-12  (must be logged in)
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (empty($_SESSION['uid'])) { http_response_code(401); echo json_encode(['error' => 'Not logged in']); exit; }
$uid = (int)$_SESSION['uid'];
$month = valid_month($_GET['month'] ?? null);
echo json_encode([
    'month'       => $month,
    'total'       => total_between($uid, "$month-01", date('Y-m-t', strtotime("$month-01"))),
    'by_category' => by_category($uid, $month),
    'last_6_months' => monthly_totals($uid, 6),
], JSON_PRETTY_PRINT);
