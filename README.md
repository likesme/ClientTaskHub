# ClientTaskHub

A clean Support Ticket & Task Manager built with: 
**PHP, MySQL(PDO), and Tabler UI**.

## Planned Features
- View and filter support tickets by status (`Open`, `In Progress`, `Closed`)
- Create, edit, and delete tickets using prepared PDO statements
- User authentication with `password_hash()` and PHP sessions

## Tech Stack
- **Backend:** PHP, MySQL (PDO)
- **Frontend UI:** [Tabler](https://github.com) (Bootstrap 5 via CDN)

## Local Setup
1. Import `database.sql` into your local MySQL server (XAMPP, Laragon, or Docker).
2. Update your database credentials in `config/database.php`.
3. Open `http://localhost/ClientTaskHub/index.php` in your browser.
