# Backers - Full-Stack Bakery Website

A full-stack web application designed for an online bakery, featuring product browsing, order processing, user authentication, and an admin management interface.

## 🛠️ Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap
- **Backend:** PHP
- **Database:** MySQL
- **Environment:** XAMPP (Apache & MySQL)

## ✨ Key Features
- **Interactive Menu:** Browse bakery offerings including cakes, pastries, brownies, and donuts.
- **Order System:** Secure placement of customer orders using SQL prepared statements to prevent security vulnerabilities.
- **Order Tracking:** Track order status and view customer detail records.
- **Admin Management:** View and manage incoming orders from an administrative panel.

## 🗄️ Database & Local Setup Instructions

1. **Clone or Download:**
   Clone this repository or extract the files into your local XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\backers`).

2. **Start Local Server:**
   Open XAMPP Control Panel and start both **Apache** and **MySQL**.

3. **Database Configuration:**
   - Open phpMyAdmin (`http://localhost/phpmyadmin/`) and create a new database named `backers_db`.
   - Import your project's SQL schema file into `backers_db`.

4. **Environment Setup (Security Best Practice):**
   - Locate `db.example.php` in the project directory.
   - Create a copy of `db.example.php` and rename it to `db.php`.
   - Open `db.php` and update the host, username, password, and database parameters matching your local MySQL setup:
     ```php
     $host = "localhost";
     $username = "root";
     $password = "YOUR_PASSWORD";
     $database = "backers_db";
     ```

5. **Run Application:**
   Open your browser and navigate to `http://localhost/backers/`.# Backers-Bakery-Website
Full-stack bakery website developed using PHP and MySQL.
