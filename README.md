# User Management System

An authentication and role-based access control (RBAC) system built with **pure PHP** (no frameworks) and **MySQL**.

## Explore the project

Start with [the database schema](sql/schema.sql) to see how accounts and roles fit together. The [admin area](admin/) handles user management. The [API](api/) supports updates from the dashboard.

For a local demo, create two test accounts. Promote one using the installation instructions below, change the other account’s role and check the result after signing in again.

## Features

- **Registration & Login** — secure signup with unique username/email validation and bcrypt password hashing
- **Session Security** — session regeneration on login, IP/User-Agent fingerprint to prevent hijacking, `HttpOnly` + `SameSite=Strict` cookies
- **Role-Based Access Control** — three roles: Admin, Moderator, User; middleware guards restrict access by role
- **Admin Dashboard** — view all users, change roles, ban/activate users (AJAX, no page reload)
- **Forgot Password** — token-based password reset flow (simulated email via error log)
- **SQL Injection Prevention** — all queries use PDO prepared statements with named parameters
- **XSS Protection** — all output sanitized with `htmlspecialchars()`
- **RESTful AJAX API** — Fetch API for admin actions with toast notifications

## Folder Structure

```
├── sql/          Database schema
├── config/       PDO connection & app bootstrap
├── includes/     Auth, Middleware, Mailer, helpers
├── views/        Header & footer templates
├── public/       Login, register, dashboard, password reset pages
├── admin/        Admin panel (role-restricted)
├── api/          AJAX endpoints for admin actions
└── assets/       CSS & JavaScript
```

## Requirements

- PHP 8.1+
- MySQL 5.7+ / MariaDB 10.3+
- Apache with `mod_rewrite` (or `AllowOverride All`)

## Installation

1. **Clone the repo**
   ```bash
   git clone https://github.com/khalledan/user-management-system.git
   cd user-management-system
   ```

2. **Import the database schema**
   ```bash
   mysql -u root -p < sql/schema.sql
   ```

3. **Configure database credentials**
   Edit `config/database.php` and update `DB_USER` / `DB_PASS` as needed.

4. **Serve the application**
   Point your Apache document root to the project folder, then open:
   ```
   http://localhost/user-management-system/public/
   ```

5. **Create an Admin user**
   Register a new account via the web UI, then manually set its `role_id` to `1` in the database:
   ```sql
   UPDATE users SET role_id = 1 WHERE email = 'your-email@example.com';
   ```

## Password Reset (Development)

The password reset link is logged to PHP's error log. Run this to see it:

```bash
tail -f /var/log/apache2/error.log   # Linux
# or check your MAMP/XAMPP log file
```

## License

MIT
