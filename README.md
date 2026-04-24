# 💰 Financial Literacy Hub - Expense Tracker Web Application

A complete web-based financial literacy platform with expense tracking, interest calculators, investment guides, and admin dashboard.

---

## 🚀 Features

- **Expense Tracker** — Track daily expenses with dynamic pie charts (daily/monthly/all-time views)
- **Interest Calculator** — Calculate simple & compound interest
- **Investment Terms Glossary** — Learn key investment concepts
- **Money Saving Tips** — Practical financial advice
- **Digital Payment Guide** — Understand modern payment methods
- **User Authentication** — Secure login/signup with session management
- **Admin Dashboard** — Manage users and view activity logs

---

## 📋 Requirements

- **XAMPP** (or any LAMP/WAMP stack)
  - PHP 7.4+
  - MySQL 5.7+
  - Apache 2.4+
- **Web Browser** (Chrome, Firefox, Edge, Safari)

---

## ⚙️ Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Yashvi-Bhadani/WDF.git
cd WDF
```

### 2. Set Up Database

1. Start **XAMPP** and launch **Apache** and **MySQL**
2. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
3. Create a new database named `adminpanel`
4. Import the schema:
   - Click on the `adminpanel` database
   - Go to **Import** tab
   - Choose file: `database/schema.sql`
   - Click **Go**

### 3. Configure Database Connection

1. Navigate to the `admin/` folder
2. Copy `db_connect.sample.php` → rename to `db_connect.php`
3. Edit `admin/db_connect.php` with your MySQL credentials:

```php
$servername = "localhost";
$username   = "root";       // your MySQL username
$password   = "";           // your MySQL password
$dbname     = "adminpanel";
```

### 4. Move Files to XAMPP

Copy the entire project folder to:

```
C:\xampp\htdocs\
```

Your structure should look like:

```
C:\xampp\htdocs\WDF\
├── admin/
├── img/
├── database/
├── index.php
├── Login.php
├── Expense_Tracker.html
└── ...
```

### 5. Access the Application

Open your browser and go to:

```
http://localhost/WDF/index.php
```

---

## 🔐 Default Login

After importing the schema, create your first user by visiting:

```
http://localhost/WDF/signUp.php
```

Select **Admin** as user type to access the admin dashboard.

---

## 📂 Project Structure

```
WDF/
├── admin/                      # Admin panel files
│   ├── admin_dashboard.php     # User management dashboard
│   ├── db_connect.php          # Database config (create from sample)
│   ├── delete_user.php
│   ├── update_user.php
│   └── logout.php
├── database/
│   └── schema.sql              # Database structure
├── img/                        # Images and icons
├── index.php                   # Landing page
├── Login.php                   # User login
├── signUp.php                  # User registration
├── Home.html                   # Main dashboard (after login)
├── Expense_Tracker.html        # Expense tracking page
├── expense_tracker.js          # Expense tracker logic
├── add_expense.php             # Add expense API
├── get_expenses.php            # Fetch expenses API
├── Interest_calculator.html    # Interest calculator tool
├── Money_SavingTips.html       # Financial tips
├── Digital_Payment.html        # Payment methods guide
├── investmentTem.html          # Investment glossary
├── About_Us.html
├── Contact_Us.html
├── FAQ.html
├── navBar.html                 # Shared navigation
├── nav2.js                     # Navigation loader
└── logout.php                  # Logout handler
```

---

## 🛠️ Key Technologies

- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Charts:** Chart.js
- **UI Components:** Flickity (carousel)

---

## 🐛 Troubleshooting

### "Connection failed" error
- Verify MySQL is running in XAMPP
- Check `admin/db_connect.php` credentials
- Ensure database `adminpanel` exists

### "File not found" errors
- Confirm all files are in `C:\xampp\htdocs\WDF\`
- Check file name case sensitivity (especially on Linux)

### Expense tracker not loading data
- Open browser console (F12) for errors
- Verify `add_expense.php` and `get_expenses.php` return JSON
- Check if user is logged in (session active)

---

## 📝 Notes

- **Case Sensitivity:** File names use mixed case (e.g., `Login.php`, `Expense_Tracker.html`). On Linux servers, ensure exact case matches.
- **Security:** Never commit `admin/db_connect.php` with real credentials. Use the `.gitignore` provided.
- **Sessions:** User sessions are tracked in the `user_sessions` table. Logout properly to avoid "already signed in" errors.

---

## 👥 Contributors

- **Yashvi Bhadani** — Developer & Project Lead
- **Hitesh Sir** — Faculty Advisor

---

## 📄 License

This project is for educational purposes. Feel free to use and modify.

---

## 🔗 Links

- **GitHub Repository:** https://github.com/Yashvi-Bhadani/WDF
- **Live Demo:** _(Add if deployed)_

---

**Made with ❤️ for Financial Literacy**
