> **Student:** Dipeen Dahal  |  **Roll No.:** 17724/24

# Lab Set 1: PHP Basics

**BIM 4th Semester — Web Technology II**

This folder contains the solutions for Questions 1–22 from the supplied lab-question PDF. Each question has its own folder and `index.php` file. There is one README for this entire Lab Set.

## Questions

| No. | Exercise | Source |
|---:|---|---|
| 1 | [PHP Data Types](./Q01-PHP-Data-Types/) | [Open source](./Q01-PHP-Data-Types/index.php) |
| 2 | [Area of a Circle](./Q02-Area-of-a-Circle/) | [Open source](./Q02-Area-of-a-Circle/index.php) |
| 3 | [Minutes to Seconds](./Q03-Minutes-to-Seconds/) | [Open source](./Q03-Minutes-to-Seconds/index.php) |
| 4 | [Sum of Two Numbers](./Q04-Sum-of-Two-Numbers/) | [Open source](./Q04-Sum-of-Two-Numbers/index.php) |
| 5 | [Area of a Triangle](./Q05-Area-of-a-Triangle/) | [Open source](./Q05-Area-of-a-Triangle/index.php) |
| 6 | [Age in Days](./Q06-Age-in-Days/) | [Open source](./Q06-Age-in-Days/index.php) |
| 7 | [Football Team Points](./Q07-Football-Team-Points/) | [Open source](./Q07-Football-Team-Points/index.php) |
| 8 | [Compare String Lengths](./Q08-Compare-String-Lengths/) | [Open source](./Q08-Compare-String-Lengths/index.php) |
| 9 | [Divisible by Five](./Q09-Divisible-by-Five/) | [Open source](./Q09-Divisible-by-Five/index.php) |
| 10 | [Recursive String Length](./Q10-Recursive-String-Length/) | [Open source](./Q10-Recursive-String-Length/index.php) |
| 11 | [Triangle or Parallelogram Area](./Q11-Triangle-or-Parallelogram-Area/) | [Open source](./Q11-Triangle-or-Parallelogram-Area/index.php) |
| 12 | [Find String in Array](./Q12-Find-String-in-Array/) | [Open source](./Q12-Find-String-in-Array/index.php) |
| 13 | [Get Array Element by Index](./Q13-Get-Array-Element-by-Index/) | [Open source](./Q13-Get-Array-Element-by-Index/index.php) |
| 14 | [Minimum Cars Required](./Q14-Minimum-Cars-Required/) | [Open source](./Q14-Minimum-Cars-Required/index.php) |
| 15 | [Sum or Triple Sum](./Q15-Sum-or-Triple-Sum/) | [Open source](./Q15-Sum-or-Triple-Sum/index.php) |
| 16 | [Add if Prefix](./Q16-Add-if-Prefix/) | [Open source](./Q16-Add-if-Prefix/index.php) |
| 17 | [Repeat First Two Characters](./Q17-Repeat-First-Two-Characters/) | [Open source](./Q17-Repeat-First-Two-Characters/index.php) |
| 18 | [Add Last Character at Both Ends](./Q18-Add-Last-Character-at-Both-Ends/) | [Open source](./Q18-Add-Last-Character-at-Both-Ends/index.php) |
| 19 | [Add First Three Characters at Both Ends](./Q19-Add-First-Three-Characters-at-Both-Ends/) | [Open source](./Q19-Add-First-Three-Characters-at-Both-Ends/index.php) |
| 20 | [Largest of Three Integers](./Q20-Largest-of-Three-Integers/) | [Open source](./Q20-Largest-of-Three-Integers/index.php) |
| 21 | [Uppercase Last Three Characters](./Q21-Uppercase-Last-Three-Characters/) | [Open source](./Q21-Uppercase-Last-Three-Characters/index.php) |
| 22 | [Simple Interest Calculator](./Q22-Simple-Interest-Calculator/) | [Open source](./Q22-Simple-Interest-Calculator/index.php) |

## Requirements

- PHP 8.1 or newer (PHP 8.2+ recommended)
- A local PHP server such as XAMPP, WAMP, MAMP or PHP's built-in server
- MySQL/MariaDB for database exercises (Lab Sets 7 and selected later exercises)
- Composer and Laravel requirements for Lab Set 10

## Run a question

1. Start your local PHP server.
2. Open the relevant question folder in your browser, for example `http://localhost/BIM-4th-Semester-Web-Technology-II/Lab-01-PHP-Basics/Q01-.../`.
3. Submit the form where provided and inspect the result.

Alternatively, from a question folder run `php -S 127.0.0.1:8000` and open `http://127.0.0.1:8000`.

## Notes

- Use sample values for practice; change them to your own test data when required by your instructor.
- Database exercises require a database named `web_lab` unless the question source says otherwise. Update connection credentials to match your local MySQL setup.
- Email exercises use PHP `mail()`. A working mail transport must be configured; a local XAMPP installation may not send email until SMTP is configured.
- File upload exercises create an `uploads` folder when needed. Keep uploads out of a public production environment without access controls.
- This is a learning/lab implementation. Do not deploy demo authentication, sample credentials, or simplified CRUD code as a production system.
