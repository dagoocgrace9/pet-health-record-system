# 🐾 Pet Health Record System

A PHP + MySQL CRUD web application for managing pet health records with user authentication.

---

## 📁 Folder Structure

```
pet_health/
├── index.php                  ← Dashboard (protected)
├── config.php                 ← DB connection & constants
├── pet_health_db.sql          ← Database setup SQL
├── README.md
│
├── auth/
│   ├── login.php              ← Login page
│   ├── register.php           ← Registration page
│   └── logout.php             ← Session destroy + redirect
│
├── admin/
│   ├── pets/
│   │   ├── add.php            ← Add new pet
│   │   ├── view.php           ← View pet profile + records
│   │   ├── edit.php           ← Edit pet info
│   │   └── delete.php         ← Delete pet (cascades records)
│   └── records/
│       ├── add.php            ← Add health record
│       ├── edit.php           ← Edit health record
│       └── delete.php         ← Delete health record
│
├── includes/
│   ├── header.php             ← Shared navbar + HTML head
│   ├── footer.php             ← Shared footer + scripts
│   ├── flash.php              ← Flash message helper
│   └── auth_check.php         ← Session guard for protected pages
│
└── assets/
    ├── css/
    │   └── style.css          ← Custom styles
    ├── js/
    │   └── main.js            ← Delete confirm, due-date highlight, etc.
    └── img/                   ← (Place images here)
```

---

## ⚙️ Setup Instructions

### 1. Requirements
- XAMPP / Laragon (PHP 8+ & MySQL)
- A browser

### 2. Place the project
Copy the `pet_health/` folder to:
- **XAMPP**: `C:/xampp/htdocs/pet_health/`
- **Laragon**: `C:/laragon/www/pet_health/`

### 3. Create the database
1. Open `http://localhost/phpmyadmin`
2. Click **Import**
3. Select `pet_health_db.sql`
4. Click **Go**

### 4. Configure DB credentials
Edit `config.php` if needed:
```php
define('DB_USER', 'root');   // your username
define('DB_PASS', '');       // your password
```

### 5. Run the app
Open: `http://localhost/pet_health/`

---

## 🔐 Demo Accounts

| Role  | Email                  | Password  |
|-------|------------------------|-----------|
| Admin | admin@pethealth.com    | password  |
| User  | juan@email.com         | password  |

---

## ✅ Features

- **Authentication** — Register, Login, Logout with hashed passwords (bcrypt)
- **Role-based access** — Admin sees all pets; users see only their own
- **Pet CRUD** — Add, view, edit, delete pets with species, breed, age, gender, owner info
- **Health Records CRUD** — Vet visits, vaccinations, deworming with next due date
- **Flash messages** — Success/error feedback after every action
- **Due date alerts** — Overdue and due-soon highlights in the records table
- **Cascade delete** — Deleting a pet removes all its health records automatically
- **Password toggle** — Show/hide password on login & register forms
- **Bootstrap 5 UI** — Responsive, mobile-friendly design

---

## 🛠 Tech Stack

| Layer     | Technology           |
|-----------|----------------------|
| Backend   | PHP 8+               |
| Database  | MySQL / MariaDB      |
| Frontend  | Bootstrap 5 + Bootstrap Icons |
| Auth      | PHP Sessions + bcrypt |
| Dev tools | XAMPP / Laragon      |
