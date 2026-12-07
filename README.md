Online Course Enrollment System (OCES)

A PHP and MySQL web application that lets students register for an account, log in, browse the courses offered in each semester, enroll, view their schedule, and drop classes. Built for CST499: Capstone for Computer Software Technology at the University of Arizona Global Campus.

Author: Sean Taylor

FEATURES

Student registration with server-side validation and salted bcrypt password hashing.
Login with sessions and a generic error message for bad credentials.
Course listings filtered by semester (spring, summer, fall) with seats remaining.
Enrollment that enforces each course's maximum enrollment and blocks duplicate enrollments.
"My Schedule" page grouped by semester.
Dropping a class with a confirmation popup.
Prepared statements for all database queries.
Technical errors written to the server log, with only generic messages shown to users.

REQUIREMENTS

XAMPP with Apache, MySQL (MariaDB), and PHP 8.1 or newer.
A web browser with an internet connection (Bootstrap loads from a CDN).

SETUP

1. Install XAMPP and open the XAMPP Control Panel. Start Apache and MySQL.
2. Copy the contents of the PHP_Code folder into C:\xampp\htdocs\cst499.
3. Open phpMyAdmin at http://localhost/phpmyadmin and run the SQL scripts in this order from the SQL tab:
   1. createDb.sql creates the cst499_db database and the users table.
   2. createDB2.sql creates the courses, course_offerings, enrollments, and waiting_list tables.
   3. addClasses.sql loads eight sample courses and 14 semester offerings.
4. Open http://localhost/cst499/ in a browser.

Run createDb.sql only on a new setup. It drops and recreates the users table, so it will fail or erase accounts if the other tables already exist.

The database connection uses the XAMPP defaults (host localhost, user root, blank password). These settings are in Database.php. Change them for any environment other than a local development machine.

HOW TO USE IT

1. Click Register, create an account, then click Log In.
2. On the dashboard, choose Register for Classes, pick a semester, and click Enroll.
3. Choose My Schedule to see your classes. Click Drop and confirm to remove one.

PROJECT FILES

index.php: Landing page.
register.php: Registration form, validation, and saving the new user.
login.php: Login form and credential check.
logout.php: Ends the session.
auth.php: Redirects visitors who are not logged in.
dashboard.php: Home page after login.
courses.php: Course list by semester and enrollment logic.
schedule.php: Student schedule and dropping classes.
Database.php: Reusable MySQL connection class.
errors.php: Logs errors and shows a generic error page.
createDb.sql, createDB2.sql, addClasses.sql: Database setup scripts.

DATABASE TABLES

users: Accounts and profiles (unique user ID and email, password hash, role).
courses: Course code, title, and maximum enrollment.
course_offerings: Links a course to a semester (unique course and semester pair).
enrollments: Links a student to an offering (unique student and offering pair).
waiting_list: Table for the planned waiting list feature.

Foreign keys with cascading deletes keep the tables consistent.

ERROR HANDLING

Database and unexpected errors are written to the Apache error log (C:\xampp\apache\logs\error.log). Users see only a generic message.

FUTURE WORK

These items are described in the Software Requirements Specification and are not implemented in this release:

Administrator page for creating and editing courses (REQ-7).
Waiting list pages: joining, first-in first-out ordering, and moving the first student into a freed seat (REQ-11, REQ-12).
Email notification and the 24-hour seat hold (REQ-14, REQ-15, REQ-20).
HTTPS for production deployment (REQ-21).
Administrator access controls (REQ-26).
Formal performance and load testing (REQ-22, REQ-23).