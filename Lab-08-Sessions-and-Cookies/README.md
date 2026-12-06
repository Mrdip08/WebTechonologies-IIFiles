> **Student:** Dipeen Dahal  |  **Roll No.:** 17724/24

# Lab Set 8: Session and Cookies

**BIM 4th Semester — Web Technology II**

This folder contains the solutions for Questions 57–61 from the supplied lab-question PDF. Each question has its own folder and `index.php` file. There is one README for this entire Lab Set.

## Questions

| No. | Exercise | Source |
|---:|---|---|
| 57 | [Create and Read Cookie](./Q57-Create-and-Read-Cookie/) | [Open source](./Q57-Create-and-Read-Cookie/index.php) |
| 58 | [Create, Access and Destroy Cookie](./Q58-Create,-Access-and-Destroy-Cookie/) | [Open source](./Q58-Create,-Access-and-Destroy-Cookie/index.php) |
| 59 | [Login Form Validation](./Q59-Login-Form-Validation/) | [Open source](./Q59-Login-Form-Validation/index.php) |
| 60 | [Session and Cookie Login System](./Q60-Session-and-Cookie-Login-System/) | [Open source](./Q60-Session-and-Cookie-Login-System/index.php) |
| 61 | [Session Timeout](./Q61-Session-Timeout/) | [Open source](./Q61-Session-Timeout/index.php) |

## Requirements

- PHP 8.1 or newer (PHP 8.2+ recommended)
- A local PHP server such as XAMPP, WAMP, MAMP or PHP's built-in server
- MySQL/MariaDB for database exercises (Lab Sets 7 and selected later exercises)
- Composer and Laravel requirements for Lab Set 10

## Run a question

1. Start your local PHP server.
2. Open the relevant question folder in your browser, for example `http://localhost/BIM-4th-Semester-Web-Technology-II/Lab-08-Sessions-and-Cookies/Q57-.../`.
3. Submit the form where provided and inspect the result.

Alternatively, from a question folder run `php -S 127.0.0.1:8000` and open `http://127.0.0.1:8000`.

## Notes

- Use sample values for practice; change them to your own test data when required by your instructor.
- Database exercises require a database named `web_lab` unless the question source says otherwise. Update connection credentials to match your local MySQL setup.
- Email exercises use PHP `mail()`. A working mail transport must be configured; a local XAMPP installation may not send email until SMTP is configured.
- File upload exercises create an `uploads` folder when needed. Keep uploads out of a public production environment without access controls.
- This is a learning/lab implementation. Do not deploy demo authentication, sample credentials, or simplified CRUD code as a production system.
