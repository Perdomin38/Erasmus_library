# 🌍 Erasmus Student Library 📚

## 📖 About The Project
This project was developed as the final assignment for the **"Programming for Web"** course during my Erasmus exchange program. The core requirement was to implement a web application related to the Erasmus experience. I decided to build a digital library specifically designed to help international students easily find, borrow, and manage study materials and cultural books during their semester abroad.

## ⚙️ Purpose & Application Flow
The application serves as a fully functional, dynamic catalog with a role-based authentication system. 

**Application Flow:**
1. **Public Access:** Any user can view the catalog, but borrowing requires an account.
2. **Authentication:** Students can register with standard email addresses. 
3. **Student Dashboard:** Once logged in, students can borrow available books (stock is managed in real-time) and track their loans in the "My Books" section.
4. **Automated Logic:** The system automatically calculates a 45-day return deadline. When the main catalog loads, an automated script checks for overdue books, returns them to the system, and restores the stock.
5. **Admin Privileges:** Users with an "admin" role have access to an exclusive, restricted dashboard to oversee the system.

## 🛠️ Tech Stack
* **Frontend:** HTML5, CSS3, Vanilla JavaScript
* **Backend:** PHP (Procedural)
* **Database:** MySQL (Relational structure)

## 🚀 How to Run the Project Locally

You can run this project using any local web server environment like XAMPP, MAMP, WAMP, or LAMP.

### Prerequisites
* A local server with PHP support.
* MySQL database server.

### Installation Steps
1. **Clone the repository** into your local server's root directory (e.g., `htdocs` for XAMPP):
   ```bash
   git clone https://github.com/Perdomin38/Erasmus_library.git
   ```
2. **Create the database:** open phpMyAdmin (or the MySQL CLI), create a database called `erasmus_library` and import `database/erasmus_library.sql`. It creates the tables and some sample books and users.
3. **Check the connection settings** in `config/config.php` (default: `localhost`, user `root`, empty password, database `erasmus_library`).
4. **Open the app** at `http://localhost/Erasmus_library/` and log in with one of the sample accounts, `admin@example.com` / `admin123` (admin) or `student@example.com` / `student123` (student).

## 📁 Project Structure
```text
index.php        Public catalog + automatic return of overdue loans (45 days)
login.php        Login / register.php  Sign-up / forgot.php  Password reset
my_books.php     Student dashboard with active loans and due dates
admin.php        Restricted admin dashboard
config/          Database connection settings
database/        MySQL dump (schema + sample data)
assets/          Stylesheet
```

## ⚠️ Note
This is an academic project built to practise server-side web development. Passwords are stored in plain text and the sample credentials are public, so it is **not** meant for production use.
