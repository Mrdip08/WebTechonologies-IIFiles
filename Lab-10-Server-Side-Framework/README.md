> **Student:** Dipeen Dahal  |  **Roll No.:** 17724/24

# Lab Set 10: Server-Side Framework (Laravel)

**BIM 4th Semester — Web Technology II**

This folder contains the solutions for Questions 64–67 from the supplied lab-question PDF. Each question has its own folder and `index.php` file. There is one README for this entire Lab Set.

## Questions

| No. | Exercise | Source |
|---:|---|---|
| 64 | [Laravel Installation and Configuration](./Q64-Laravel-Installation-and-Configuration/) | [Open source](./Q64-Laravel-Installation-and-Configuration/index.php) |
| 65 | [Laravel Routing and Views](./Q65-Laravel-Routing-and-Views/) | [Open source](./Q65-Laravel-Routing-and-Views/index.php) |
| 66 | [Laravel Controller and Form Processing](./Q66-Laravel-Controller-and-Form-Processing/) | [Open source](./Q66-Laravel-Controller-and-Form-Processing/index.php) |
| 67 | [Laravel Database CRUD](./Q67-Laravel-Database-CRUD/) | [Open source](./Q67-Laravel-Database-CRUD/index.php) |

## Requirements

- PHP 8.1 or newer (PHP 8.2+ recommended)
- A local PHP server such as XAMPP, WAMP, MAMP or PHP's built-in server
- MySQL/MariaDB for database exercises (Lab Sets 7 and selected later exercises)
- Composer and Laravel requirements for Lab Set 10

## Run a question

1. Start your local PHP server.
2. Open the relevant question folder in your browser, for example `http://localhost/BIM-4th-Semester-Web-Technology-II/Lab-10-Server-Side-Framework/Q64-.../`.
3. Submit the form where provided and inspect the result.

Alternatively, from a question folder run `php -S 127.0.0.1:8000` and open `http://127.0.0.1:8000`.

## Notes

- Use sample values for practice; change them to your own test data when required by your instructor.
- Database exercises require a database named `web_lab` unless the question source says otherwise. Update connection credentials to match your local MySQL setup.
- Email exercises use PHP `mail()`. A working mail transport must be configured; a local XAMPP installation may not send email until SMTP is configured.
- File upload exercises create an `uploads` folder when needed. Keep uploads out of a public production environment without access controls.
- This is a learning/lab implementation. Do not deploy demo authentication, sample credentials, or simplified CRUD code as a production system.

## Laravel setup (Questions 64–67)

Install a current Laravel application separately using Composer:

```bash
composer create-project laravel/laravel web-lab
cd web-lab
php artisan key:generate
php artisan serve
```

Open `http://127.0.0.1:8000`. These four question folders contain the lab exercise entry files and starter guidance. Laravel routes, controllers, Blade views, models and migrations must be placed in their corresponding locations inside the Laravel application; the Q64–Q67 `index.php` files are explanatory lab launch pages, not replacements for Laravel's `public/index.php`.

For Q65, add the requested routes in `routes/web.php` and create Blade files in `resources/views/`. For Q66, create a controller using `php artisan make:controller StudentController`, add validation with `$request->validate(...)`, and pass the validated data to a Blade view. For Q67, create a model and migration with `php artisan make:model Student -mcr`, configure `.env`, define CRUD routes/controller methods and run `php artisan migrate`.


## Included Laravel source files

Questions 65–67 now include framework files under each question's `laravel-files/` folder. Copy each file into the matching location of your installed Laravel project. For Q67, configure a MySQL database in `.env`, then run `php artisan migrate`. Start the project with `php artisan serve` and use the routes shown in each `routes/web.php` file. Do not copy the lab `index.php` into Laravel's `public/` directory; it is a standalone explanation page.
