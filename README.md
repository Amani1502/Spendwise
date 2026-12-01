# 💰 SpendWise – Personal Expense Tracker

SpendWise is a personal expense tracking web application designed to help users manage their daily spending, set monthly budgets, and understand their financial habits through visual analytics.

## 📌 About the Project

SpendWise allows users to maintain their personal expenses in one place. Users can create an account, securely log in, add and manage expenses, set monthly budgets, and monitor their spending through an easy-to-use dashboard.

The application provides spending summaries, category-wise charts, monthly analytics, search and filtering options, and CSV export functionality.

## ✨ Features

- 🔐 User registration and secure login
- 💰 Add, edit, and delete expenses
- 📅 Track daily and monthly spending
- 🎯 Set monthly spending budgets
- 📊 Dashboard with expense summaries
- 📈 Category-wise spending charts
- 📉 Monthly spending analytics
- 🔎 Search and filter expenses
- 📥 Export expenses as CSV
- 🚦 Budget usage and spending warnings
- 🔒 Password hashing and secure authentication
- 🛡️ CSRF protection for important forms
- 🗄️ MySQL database for storing user and expense data

## 🧾 Example Expense

Users can record expenses such as:

| Expense | Amount | Category | Date |
|---|---:|---|---|
| Lunch | ₹250 | Food | Today |
| Bus Ticket | ₹50 | Travel | Today |
| Electricity Bill | ₹1,200 | Bills | This Month |

## 📊 Dashboard

The dashboard gives users a quick overview of their finances, including:

- Total amount spent
- Current month's expenses
- Remaining monthly budget
- Budget usage percentage
- Category-wise spending
- Recent expenses
- Monthly spending trends

## 📂 Expense Management

Users can easily manage their expense records.

Each expense can contain information such as:

- Expense name
- Amount
- Category
- Date
- Optional description

Users can edit or delete existing records whenever required.

## 🎯 Budget Management

Users can set a monthly budget, for example:

```text
Monthly Budget: ₹5,000
Total Spent:    ₹3,750
Remaining:      ₹1,250
```

SpendWise displays the current budget usage and provides visual indicators when spending approaches the set limit.

## 📈 Analytics

SpendWise provides visual insights into spending patterns.

### Category Analytics

Expenses can be grouped into categories such as:

- Food
- Travel
- Bills
- Shopping
- Entertainment
- Health
- Other

### Monthly Analytics

Users can also view spending trends across the previous months to understand how their expenses change over time.

## 📥 CSV Export

Users can export their expense records as a CSV file.

The exported data can be opened in applications such as:

- Microsoft Excel
- Google Sheets
- Other spreadsheet applications

## 🔐 Security

Security was considered while developing the application.

The project includes:

- Password hashing
- Prepared SQL statements
- Session-based authentication
- CSRF protection
- Input validation
- Output escaping
- Authentication checks for protected pages

## 🛠️ Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Chart.js
- CSV

## 🗄️ Database

SpendWise uses MySQL to store application data such as:

- User accounts
- Expenses
- Monthly budgets
- Categories
- Other application records

## 🚀 Getting Started

### Requirements

Before running the project locally, install:

- XAMPP
- Apache
- MySQL
- PHP
- A modern web browser

### Installation

1. Clone or download this repository.

2. Place the project inside your XAMPP `htdocs` folder.

Example:

```text
C:\xampp\htdocs\spendwise
```

3. Start **Apache** and **MySQL** from the XAMPP Control Panel.

4. Create a MySQL database for the project.

5. Import the project's SQL database file if provided.

6. Configure the database connection in the project configuration file.

7. Open the application in your browser:

```text
http://localhost/spendwise/
```

## 📁 Project Structure

```text
SpendWise/
│
├── index.php
├── login.php
├── register.php
├── dashboard.php
│
├── expenses/
│   ├── add.php
│   ├── edit.php
│   └── delete.php
│
├── config/
│   └── database.php
│
├── assets/
│   ├── css/
│   └── js/
│
├── charts/
│
├── export/
│
└── database/
    └── spendwise.sql
```

> The exact structure may vary depending on the current version of the project.

## 💡 Why I Built This Project

SpendWise was created to practice building a complete web application rather than a simple static website.

The project demonstrates practical development concepts including authentication, database operations, CRUD functionality, form handling, data visualization, budget management, and basic web security.

## 🎓 Resume Project

**SpendWise – Personal Expense Tracker**

Built a PHP and MySQL expense tracking application with secure user authentication, expense CRUD operations, monthly budget management, spending analytics, category-wise charts, search/filter functionality, and CSV export.

## 🔮 Future Improvements

- Recurring expense support
- Multiple currency support
- Custom expense categories
- Dark mode
- PDF expense reports
- Email notifications
- Advanced financial insights
- Mobile-friendly PWA support

## 👩‍💻 Author

**Amani Gundu**

GitHub: `amani1502`

---

⭐ If you find this project useful, consider giving the repository a star.
