> **Student:** Dipeen Dahal  |  **Roll No.:** 17724/24

# Lab Set 7: Working with Database

**BIM 4th Semester — Web Technology II**

This folder contains the solutions for Questions 52–56 from the supplied lab-question PDF. Each question has its own folder and `index.php` file. There is one README for this entire Lab Set.

## Questions

| No. | Exercise | Source |
|---:|---|---|
| 52 | [PHP MySQL Connection](./Q52-PHP-MySQL-Connection/) | [Open source](./Q52-PHP-MySQL-Connection/index.php) |
| 53 | [Student CRUD with MySQL](./Q53-Student-CRUD-with-MySQL/) | [Open source](./Q53-Student-CRUD-with-MySQL/index.php) |
| 54 | [Courses and Students CRUD](./Q54-Courses-and-Students-CRUD/) | [Open source](./Q54-Courses-and-Students-CRUD/index.php) |
| 55 | [Search and Filter Students](./Q55-Search-and-Filter-Students/) | [Open source](./Q55-Search-and-Filter-Students/index.php) |
| 56 | [Database Mark Sheet](./Q56-Database-Mark-Sheet/) | [Open source](./Q56-Database-Mark-Sheet/index.php) |

## Requirements

- PHP 8.1 or newer (PHP 8.2+ recommended)
- A local PHP server such as XAMPP, WAMP, MAMP or PHP's built-in server
- MySQL/MariaDB for database exercises (Lab Sets 7 and selected later exercises)
- Composer and Laravel requirements for Lab Set 10

## Run a question

1. Start your local PHP server.
2. Open the relevant question folder in your browser, for example `http://localhost/BIM-4th-Semester-Web-Technology-II/Lab-07-Database/Q52-.../`.
3. Submit the form where provided and inspect the result.

Alternatively, from a question folder run `php -S 127.0.0.1:8000` and open `http://127.0.0.1:8000`.

## Notes

- Use sample values for practice; change them to your own test data when required by your instructor.
- Database exercises require a database named `web_lab` unless the question source says otherwise. Update connection credentials to match your local MySQL setup.
- Email exercises use PHP `mail()`. A working mail transport must be configured; a local XAMPP installation may not send email until SMTP is configured.
- File upload exercises create an `uploads` folder when needed. Keep uploads out of a public production environment without access controls.
- This is a learning/lab implementation. Do not deploy demo authentication, sample credentials, or simplified CRUD code as a production system.
