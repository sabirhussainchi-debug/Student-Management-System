# Student-Management-System

![PHP](https://img.shields.io/badge/PHP-Backend-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-Frontend-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Styling-1572B6?logo=css3&logoColor=white)

A full-stack **Student Management System** developed with **HTML, CSS, JavaScript, PHP, and MySQL** for the **Devixo Solutions Summer Internship (Web Development — Week 3, Task 03)**. It provides user authentication, role-based access control (Admin / User), permanent MySQL storage, full student CRUD operations, search, pagination, and a responsive dashboard.

---

## Features

### Authentication & Access Control
- User **Register**, **Login**, and **Logout** workflows (`auth/`)
- **Role-Based Login** supporting **Admin** and **User** access levels

### Student Management (CRUD)
- **Add** new student records
- **Edit** existing student records
- **Delete** student records via dedicated API handler
- **View** detailed profiles for individual students
- **Search** student records quickly
- **Pagination** across student listings

### Dashboard
- **Total Students** count
- **Statistics Cards** summary
- **Recent Registrations** overview
- Integrated **Search Bar**

### UI & Database
- **Permanent storage** using MySQL (`database.sql`)
- **Responsive Design** and clean dashboard layout
- **Form Validation** and **Loading Indicators**

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript |
| **Backend** | PHP |
| **Database** | MySQL / MariaDB |
| **Local Server** | XAMPP (Apache, MySQL, phpMyAdmin) |

---

## Project Structure

```text
<Student-managent>/
├── api/
│   └── delete_student.php      # API endpoint to delete student records
├── assets/
│   └── css/
│       ├── js/
│       │   └── app.js          # Client-side JavaScript logic
│       └── style.css           # Stylesheet & responsive layout
├── auth/
│   ├── login.php               # User login page & authentication
│   ├── logout.php              # Session termination / logout
│   └── register.php            # User registration page
├── config/
│   └── db.php                  # MySQL database connection setup
├── database.sql                # Database schema & initial SQL setup
├── index.php                   # Main dashboard / entry point
├── student_form.php            # Add / Edit student form
├── student_view.php            # Individual student details view
└── students.php                # Student directory, search & pagination
```

---

## Prerequisites

- [XAMPP](https://www.apachefriends.org/) (with **Apache** and **MySQL**)
- A modern web browser (Chrome, Edge, Firefox)
- [Git](https://git-scm.com/) *(optional, for cloning)*

---

## Installation & Setup (XAMPP)

1. **Clone or copy** the repository into your XAMPP `htdocs` folder:
   ```bash
   cd C:\xampp\htdocs
   git clone [https://github.com/](https://github.com/)<your-username>/<your-repo-name>.git
   ```
   *(Or copy the project folder manually to `C:\xampp\htdocs\<your-folder-name>\`.)*

2. **Start services** in the **XAMPP Control Panel**:
   - Start **Apache**
   - Start **MySQL**

3. **Import the database:**
   - Open `http://localhost/phpmyadmin`
   - Create a database (if not auto-created by your SQL file)
   - Click **Import**, select `database.sql`, and click **Import / Go**

4. **Verify database configuration:**
   - Open `config/db.php` and confirm the host, username, password, and database name match your local MySQL settings.

5. **Run the application:**
   - Open your browser and navigate to:
     ```text
     http://localhost/student-management/
     ```

---


| View | Preview |
| :--- | :--- |
| **Login / Register** | `![Login Page](screenshots/login.png)` |
| **Dashboard** | `![Dashboard](screenshots/dashboard.png)` |
| **Students List & Pagination** | `![Students List](screenshots/students.png)` |
| **Add / Edit Student Form** | `![Student Form](screenshots/student_form.png)` |
| **Student Details View** | `![Student Details](screenshots/student_view.png)` |

---

## Internship Details

- **Program:** Devixo Solutions — Summer Internship
- **Track:** Web Development Internship
- **Task:** Week 3, Task 03 — Full Stack Student Management System
- **Theme:** Advanced Concepts & Real-World Project Development

---

## Future Improvements

- Export student records to CSV / PDF
- Additional filters (by course, status, or semester)
- Automated password reset and email notifications
- Profile photo uploads for students

## Demo Login Credentials (Local Testing)

Use these test accounts after importing `database.sql` (or create them via `auth/register.php`):

| Role | Username / Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `Admin@123` |
| **User** | `user@example.com` | `User@123` |

> **Note:** These credentials are for local XAMPP testing only. Change them or remove public demo accounts before deploying to a live server.
This project is created for educational and internship portfolio purposes. You may add an [MIT License](LICENSE) if you wish to allow open reuse.
