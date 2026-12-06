> **Student:** Dipeen Dahal  |  **Roll No.:** 17724/24

# Lab Set 3: PHP Built-in String and Array Functions

**BIM 4th Semester — Web Technology II**

This folder contains the solutions for Questions 26–36 from the supplied lab-question PDF. Each question has its own folder and `index.php` file. There is one README for this entire Lab Set.

## Questions

| No. | Exercise | Source |
|---:|---|---|
| 26 | [String Analysis Form](./Q26-String-Analysis-Form/) | [Open source](./Q26-String-Analysis-Form/index.php) |
| 27 | [String Comparison, Search and Email Parts](./Q27-String-Comparison,-Search-and-Email-Parts/) | [Open source](./Q27-String-Comparison,-Search-and-Email-Parts/index.php) |
| 28 | [Name, Email and Palindrome Processing](./Q28-Name,-Email-and-Palindrome-Processing/) | [Open source](./Q28-Name,-Email-and-Palindrome-Processing/index.php) |
| 29 | [Student Names Array Operations](./Q29-Student-Names-Array-Operations/) | [Open source](./Q29-Student-Names-Array-Operations/index.php) |
| 30 | [Student Marks Statistics](./Q30-Student-Marks-Statistics/) | [Open source](./Q30-Student-Marks-Statistics/index.php) |
| 31 | [Compare Two Class Arrays](./Q31-Compare-Two-Class-Arrays/) | [Open source](./Q31-Compare-Two-Class-Arrays/index.php) |
| 32 | [Associative Student Marks Sorting](./Q32-Associative-Student-Marks-Sorting/) | [Open source](./Q32-Associative-Student-Marks-Sorting/index.php) |
| 33 | [array_slice and array_splice](./Q33-array_slice-and-array_splice/) | [Open source](./Q33-array_slice-and-array_splice/index.php) |
| 34 | [Word Frequency Counter](./Q34-Word-Frequency-Counter/) | [Open source](./Q34-Word-Frequency-Counter/index.php) |
| 35 | [Student Records Multidimensional Array](./Q35-Student-Records-Multidimensional-Array/) | [Open source](./Q35-Student-Records-Multidimensional-Array/index.php) |
| 36 | [Combined String and Student Array Processing](./Q36-Combined-String-and-Student-Array-Processing/) | [Open source](./Q36-Combined-String-and-Student-Array-Processing/index.php) |

## Requirements

- PHP 8.1 or newer (PHP 8.2+ recommended)
- A local PHP server such as XAMPP, WAMP, MAMP or PHP's built-in server
- MySQL/MariaDB for database exercises (Lab Sets 7 and selected later exercises)
- Composer and Laravel requirements for Lab Set 10

## Run a question

1. Start your local PHP server.
2. Open the relevant question folder in your browser, for example `http://localhost/BIM-4th-Semester-Web-Technology-II/Lab-03-String-and-Array-Functions/Q26-.../`.
3. Submit the form where provided and inspect the result.

Alternatively, from a question folder run `php -S 127.0.0.1:8000` and open `http://127.0.0.1:8000`.

## Notes

- Use sample values for practice; change them to your own test data when required by your instructor.
- Database exercises require a database named `web_lab` unless the question source says otherwise. Update connection credentials to match your local MySQL setup.
- Email exercises use PHP `mail()`. A working mail transport must be configured; a local XAMPP installation may not send email until SMTP is configured.
- File upload exercises create an `uploads` folder when needed. Keep uploads out of a public production environment without access controls.
- This is a learning/lab implementation. Do not deploy demo authentication, sample credentials, or simplified CRUD code as a production system.
