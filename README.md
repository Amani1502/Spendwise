# SpendWise – Expense Tracker (PHP + SQLite/MySQL)

A full-stack personal finance app: users sign up, log expenses by category, set a monthly budget and see charts of where the money goes.

## Features
- Register / login (bcrypt password hashing, session regeneration, CSRF tokens)
- Add, edit, delete expenses (users can only touch their own rows)
- Filter by month, category, keyword; export results to CSV
- Monthly budget with progress bar and overspend warning
- Dashboard charts (Chart.js): category doughnut + 6-month trend
- JSON endpoint: `api/summary.php`
- PDO prepared statements everywhere (SQL-injection safe), output escaped (XSS safe)

## Run on XAMPP (no database setup needed)
1. Copy the `spendwise` folder to `C:\xampp\htdocs\`
2. Start **Apache** in XAMPP (MySQL is not required)
3. Open http://localhost/spendwise/ – the SQLite database file is created automatically in `data/`

To use MySQL instead: set `DB_DRIVER` to `'mysql'` in `includes/config.php`, add your root password to `DB_PASS`, and import `schema.sql`.

## Structure
```
spendwise/
├── index.php, login.php, register.php, logout.php
├── dashboard.php, expenses.php, expense_form.php
├── api/summary.php
├── includes/ (config, db, functions, header, footer)
├── css/style.css   js/app.js   schema.sql
```

## Resume line
"Built SpendWise, a PHP/MySQL expense tracker with secure authentication (bcrypt, CSRF protection, prepared statements), budget tracking, CSV export, a JSON API and Chart.js analytics dashboards."
