<?php
require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;

    if (DB_DRIVER === 'sqlite') {
        if (!is_dir(dirname(DB_FILE))) mkdir(dirname(DB_FILE), 0777, true);
        $first = !file_exists(DB_FILE);
        $pdo = new PDO('sqlite:' . DB_FILE);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        if ($first) create_sqlite_tables($pdo);
        return $pdo;
    }

    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}

/** Creates all tables + default categories the first time the app runs. */
function create_sqlite_tables(PDO $pdo): void
{
    $pdo->exec("
    CREATE TABLE users (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      email TEXT NOT NULL UNIQUE,
      password TEXT NOT NULL,
      monthly_budget REAL NOT NULL DEFAULT 0,
      created_at TEXT DEFAULT CURRENT_TIMESTAMP
    );
    CREATE TABLE categories (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      color TEXT NOT NULL,
      icon TEXT NOT NULL
    );
    CREATE TABLE expenses (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
      category_id INTEGER NOT NULL REFERENCES categories(id),
      title TEXT NOT NULL,
      amount REAL NOT NULL,
      spent_on TEXT NOT NULL,
      note TEXT,
      created_at TEXT DEFAULT CURRENT_TIMESTAMP
    );
    CREATE INDEX idx_exp_user_date ON expenses(user_id, spent_on);
    ");
    $st = $pdo->prepare('INSERT INTO categories (name, color, icon) VALUES (?,?,?)');
    foreach ([
        ['Food','#e67e22','🍽️'],['Travel','#3498db','🚌'],['Shopping','#9b59b6','🛍️'],['Bills','#e74c3c','💡'],
        ['Health','#2ecc71','💊'],['Education','#f1c40f','📚'],['Entertainment','#1abc9c','🎬'],['Other','#95a5a6','📦'],
    ] as $c) $st->execute($c);
}
