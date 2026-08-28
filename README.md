# 🍽️ Restaurant Table Reservation System

## 📌 Project Description

The **Restaurant Table Reservation System** is a web-based application that allows customers to register, log in, and reserve restaurant tables online. The admin can view customer reservations through the admin dashboard.

## 🎯 Objectives

* Make restaurant table booking easy and simple.
* Allow customers to reserve tables online.
* Store customer and reservation details in a database.
* Allow the admin to view reservations.

## ✨ Features

### 👤 Customer

* Customer Registration
* Customer Login
* View Available Tables
* Reserve a Table
* View My Reservations
* Logout

### 🔐 Admin

* Admin Login
* Admin Dashboard
* View Customer Reservations

## 🛠️ Technologies Used

* **HTML** – Page structure and forms
* **PHP** – Backend development
* **MySQL** – Database management
* **XAMPP** – Local server
* **phpMyAdmin** – Database management

## 🗄️ Database

The project uses a MySQL database named:

`restaurant_db`

### Database Tables

* `users`
* `tables`
* `reservations`
* `admin`

## 📂 Project Structure

```text
Restaurant-Table-Reservation-System/
│
├── index.php
├── register.php
├── login.php
├── reserve.php
├── my_reservations.php
├── logout.php
│
├── admin/
│   ├── login.php
│   └── dashboard.php
│
├── config/
│   └── database.php
│
└── database/
    └── restaurant_db.sql
```

## ▶️ How to Run

1. Install **XAMPP**.
2. Start **Apache** and **MySQL**.
3. Copy the project folder into:

```text
C:\xampp\htdocs\
```

4. Open **phpMyAdmin**.
5. Create a database named:

```text
restaurant_db
```

6. Import the `database/restaurant_db.sql` file.
7. Open the project in your browser:

```text
http://localhost/restaurant_reservation/
```

## 👨‍💻 Project Workflow

```text
Customer
   ↓
Register
   ↓
Login
   ↓
Reserve Table
   ↓
My Reservations
   ↓
Logout

Admin
   ↓
Admin Login
   ↓
Admin Dashboard
   ↓
View Reservations
```

## 🎓 Conclusion

The Restaurant Table Reservation System provides a simple way for customers to book restaurant tables online. It also helps the admin manage and view reservations efficiently.
