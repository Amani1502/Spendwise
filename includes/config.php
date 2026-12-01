<?php
// ---- Database ----
// 'sqlite' = zero setup. The database file is created automatically (recommended).
// 'mysql'  = use XAMPP MySQL: import schema.sql first and fill in the details below.
const DB_DRIVER = 'sqlite';

const DB_FILE   = __DIR__ . '/../data/spendwise.sqlite';

// Only needed when DB_DRIVER is 'mysql'
const DB_HOST   = 'localhost';
const DB_NAME   = 'spendwise';
const DB_USER   = 'root';
const DB_PASS   = '';          // put your MySQL root password here if you set one

const CURRENCY  = '₹';
