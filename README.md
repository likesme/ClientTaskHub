# ClientTaskHub
A clean Support Ticket & Task Manager built from scratch with **PHP, MySQL (PDO), and Tabler UI**.

## Features
- **Full Ticket CRUD:** Create, read, update, and delete support tickets (`index.php`, `create.php`, `edit.php`, `delete.php`).
- **Status Filtering:** Filter tickets dynamically by `Open`, `In Progress`, or `Closed` using whitelisted prepared statements.
- **User Authentication:** Secure registration, login, and logout (`register.php`, `login.php`, `logout.php`) using `password_hash()`, `password_verify()`, and `session_regenerate_id()`.
- **Security Best Practices:** Prepared PDO queries (`EMULATE_PREPARES => false`), input validation (`filter_input`, `filter_var`), and XSS output escaping (`htmlspecialchars`).

## Tech Stack
- **Backend:** PHP 8+, MySQL (PDO)
- **Frontend UI:** [Tabler](https://github.com) (Bootstrap 5 via CDN)

## Local Setup
1. Clone this repository into your local web server directory (e.g., `htdocs` in XAMPP or `www` in Laragon).
2. Import `database.sql` into phpMyAdmin or MySQL to create the `client_task_hub` database and sample tickets.
3. Verify your database credentials in `config/database.php`.
4. Open `http://localhost/ClientTaskHub/index.php` in your browser.



