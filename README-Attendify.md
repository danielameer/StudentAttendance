# Attendify — Student Attendance Management System

A web-based student attendance management system built with PHP and MySQL. Attendify provides a simple dashboard for viewing attendance statistics, managing student information, recording daily attendance, and reviewing attendance history.

> **Project type:** Academic / portfolio project  
> **Developer:** Daniel Ameer  
> **Status:** Local development version

## Preview

### Dashboard
![Attendify dashboard](assets/Dashboard%201.png)

### Student management
![Student management](assets/Student%20tab%201.png)

### Attendance management
![Attendance management](assets/Attendance%20tab%201.png)

### Attendance records
![Attendance records](assets/Record%20tab%201.png)

## Features

- **Dashboard:** overview of student totals, present and absent counts, attendance rate, recent attendance, and a seven-day attendance chart.
- **Student management:** add, view, edit, and delete student records.
- **Daily attendance:** record students as Present or Absent.
- **Duplicate prevention:** the database enforces one attendance record per student per date.
- **Attendance records:** review attendance history and use search and filters.
- **Responsive interface:** layout designed for desktop and smaller screens.

## Technology stack

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- Chart.js
- Font Awesome

## Requirements

- XAMPP (or another local environment with PHP and MySQL/MariaDB)
- A modern web browser
- phpMyAdmin (recommended for importing the database)

## Run locally

1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Download or clone this repository into the XAMPP `htdocs` directory.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Create a database named `student_attendance`, or select the database created by importing the SQL file.
6. Import `database/student_attendance.sql`.
7. Check `config/database.php`. The default local XAMPP settings are:

   ```php
   $host = "localhost";
   $username = "root";
   $password = "";
   $database = "student_attendance";
   ```

   Change these values if your local MySQL configuration is different.

8. Open the application in your browser:

   `http://localhost/StudentAttendance/`

## Database overview

The database contains two main tables:

- `students` — student matriculation number, name, course, semester, and creation date.
- `attendance` — student reference, attendance date, and status (`Present` or `Absent`).

The `attendance` table has a foreign key to `students` and a unique constraint on the combination of `student_id` and `attendance_date` to prevent duplicate daily records.

## Repository structure

```text
StudentAttendance/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── *.png                 # Project screenshots
├── config/
│   └── database.php
├── database/
│   └── student_attendance.sql
├── attendance.php
├── index.php
├── records.php
├── students.php
└── README.md
```

## Notes

- This repository contains a local PHP/MySQL application. GitHub Pages cannot run the PHP backend or connect to its MySQL database.
- No public live demo is available yet. To let visitors try the application online, deploy it to a PHP/MySQL-compatible host and configure a separate demo database.
- The SQL file may contain sample student records for demonstration. Replace any real or personally identifying information with fictional demo data before making the repository public.
- The database connection file uses default local XAMPP credentials. Do not commit production database passwords or other secrets.

## Future improvements

- Add administrator authentication and role-based access.
- Add CSRF protection and strengthen server-side validation.
- Add exportable attendance reports.
- Deploy a public demo using a separate database populated only with fictional data.

## Author

**Daniel Ameer**  
Diploma in Information Technology
