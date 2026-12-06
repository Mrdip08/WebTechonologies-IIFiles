# BIM 4th Semester — Web Technology II Lab Solutions

**Student:** Dipeen Dahal  
**Roll No.:** 17724/24

A GitHub-ready collection of the 67 exercises in the supplied BIM 4th Semester Web Technology-II lab-question PDF.

## Organization

There are 10 Lab Set folders. Each Lab Set has exactly one `README.md`. All question source files are listed directly inside the relevant Lab Set folder, matching the flat GitHub file-list layout.

| Lab Set | Questions | Topic |
|---|---:|---|
| 01 | 1–22 | PHP Basics |
| 02 | 23–25 | Arrays |
| 03 | 26–36 | Built-in String and Array Functions |
| 04 | 37–44 | PHP OOP |
| 05 | 45–46 | File Handling |
| 06 | 47–51 | Form Handling and Validation |
| 07 | 52–56 | Working with Database |
| 08 | 57–61 | Sessions and Cookies |
| 09 | 62–63 | Sending Email |
| 10 | 64–67 | Server-Side Framework (Laravel) |

## Requirements and running

Use PHP 8.1+ for the core PHP labs. Open each PHP file through a local PHP server. For MySQL questions, create the required database and update local credentials in the source files. For Laravel exercises, install Laravel through Composer and follow the Lab Set 10 README.

## GitHub branches

The repository includes `main` and ten Lab Set branches named `lab-set-01` through `lab-set-10`. The accompanying Git bundle contains these branches. See `GITHUB_SETUP.md` for import and push instructions.

## Important exercise notes

- Q51 uses the FY 2083/84 progressive tax bands documented in the exercise source. The calculator is educational and does not calculate every deduction, rebate, TDS or special tax case.
- Q59–Q60 contain demonstration credentials only.
- PHP `mail()` requires a configured mail transport.
- Database connection values use local development defaults and may need editing.

## Folder layout

Each `Lab-XX` folder contains exactly one `README.md` and its question files directly inside it. Filenames use the pattern `dipeen_17724-24_qN.php`. There are no individual question folders or per-question README files.
