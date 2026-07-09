# ContactHub (contactApp)

ContactHub is a PHP + MySQL web application made up of two parts:

1. **Public marketing site** — a landing page and a contact form visitors use to send messages.
2. **Admin panel** — a dashboard where an admin can manage incoming messages and team members (users).

The frontend is built with **Bootstrap 5**, **Bootstrap Icons** / **Font Awesome**, and vanilla **JavaScript (AJAX + Fetch)**. The backend is plain **PHP** using **PDO** for MySQL access — there is no framework.

![Admin sign-in screen](docs/images/dashboard-preview.png)

---

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Admin API / Script Endpoints](#admin-api--script-endpoints)
- [Screenshots](#screenshots)
- [Known Limitations](#known-limitations)

---

## Features

### Public site
- Landing page (hero, features, call-to-action sections)
- Contact form that stores submissions to the database
- Custom 404 page

### Admin panel
- Admin sign-in / sign-up
- Dashboard overview
- **Message Center** — view, search, view details of, and delete contact-form submissions
- **Team Management** — list, search, add, edit, and delete users/team members, including profile image and role/status
- Settings page (system preferences)
- Session-based logout

---

## Tech Stack

| Layer      | Technology |
|------------|------------|
| Language   | PHP (procedural, PDO for DB access) |
| Database   | MySQL / MariaDB |
| Frontend   | HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, Font Awesome |
| Scripting  | Vanilla JavaScript (`js/app.js`, Fetch/AJAX calls to the `Admin/script` endpoints) |
| Password hashing | PHP `password_hash` / `password_verify` (bcrypt) |

---

## Project Structure

```
contactApp/
├── index.php              # Public landing page
├── contact.php             # Public contact form
├── not-found.php           # Custom 404 page
├── header.php / footer.php # Shared public layout partials
├── css/style.css           # Public site styles
├── js/app.js                # Public + admin JS logic (AJAX calls, form handling)
├── database/
│   └── contactapp.sql       # MySQL schema + seed data
├── docs/
│   └── images/
│       └── dashboard-preview.png   # Screenshot used in this README
└── Admin/
    ├── index.php            # Admin sign-in page
    ├── signup.php           # Admin account creation page
    ├── dashboard.php        # Admin dashboard
    ├── team.php              # Team / user management page
    ├── setting.php           # Settings page
    ├── detail-message.php    # Single message detail view
    ├── edit-user.php         # Edit user view
    ├── sidebar.php / footer.php  # Shared admin layout partials
    ├── css/style.css          # Admin panel styles
    ├── images/                 # Uploaded profile images
    ├── Public/                 # Static admin assets
    ├── config/
    │   └── config.php          # PDO database connection
    └── script/                 # Backend endpoints called via AJAX (see below)
        ├── create-account.php
        ├── login-account.php
        ├── logout.php
        ├── user.php
        ├── single-user.php
        ├── search-user.php
        ├── edit-user.php
        ├── delete-user.php
        ├── fetch-data.php
        ├── single-message.php
        ├── search-data.php
        ├── delete-message.php
        └── insert-data.php
```

---

## Database Schema

The schema lives in [`database/contactapp.sql`](database/contactapp.sql) and defines two tables:

### `message`
Stores contact-form submissions.

| Column   | Type          | Notes |
|----------|---------------|-------|
| id       | int, PK, AI   | |
| sender   | varchar(100)  | Sender's name |
| email    | varchar(100)  | Sender's email |
| phone    | varchar(100)  | Sender's phone |
| subject  | varchar(100)  | Message subject |
| message  | text          | Message body |
| date     | varchar(20)   | Submission date |

### `user`
Stores admin/team member accounts.

| Column          | Type          | Notes |
|-----------------|---------------|-------|
| id              | int, PK, AI   | |
| name            | varchar(200)  | |
| email           | varchar(200)  | |
| password        | text          | Hashed password |
| prof_img        | text, nullable| Profile image filename (stored under `Admin/images/`) |
| phone           | varchar(50)   | |
| role            | varchar(50)   | Default `user`; admin accounts use `admin` |
| account_status  | varchar(50)   | Default `active` |
| date            | varchar(50)   | Account creation date |

---

## Installation

**Requirements:** PHP 8+, MySQL/MariaDB, a web server (Apache/XAMPP/WAMP/Laragon), and the `pdo_mysql` PHP extension enabled.

1. Copy/clone the project into your web server's document root (e.g. `htdocs/contactApp` for XAMPP).
2. Create a database named `contactapp` in phpMyAdmin (or via CLI):
   ```sql
   CREATE DATABASE contactapp;
   ```
3. Import the schema:
   ```bash
   mysql -u root contactapp < database/contactapp.sql
   ```
   (or use phpMyAdmin's **Import** tab with `database/contactapp.sql`)
4. Update the database credentials in `Admin/config/config.php` if they differ from your local setup (see [Configuration](#configuration)).
5. Start your server (e.g. `http://localhost/contactApp/`).

---

## Configuration

Database connection settings are defined in `Admin/config/config.php`:

```php
$db_name  = "mysql:host=localhost;dbname=contactapp";
$username = 'root';
$password = '';
```

Update `$username` and `$password` to match your MySQL setup. This file is included by every script under `Admin/script/`.

> ⚠️ The seeded database dump includes a pre-hashed admin password. For a fresh setup, register a new admin through `Admin/signup.php` or insert your own hashed row.

---

## Usage

| Area | URL | Description |
|------|-----|-------------|
| Public site | `/index.php` | Landing page |
| Contact form | `/contact.php` | Visitors submit inquiries, saved to the `message` table |
| Admin sign-in | `/Admin/index.php` | Admin login |
| Admin sign-up | `/Admin/signup.php` | Create a new admin/user account |
| Dashboard | `/Admin/dashboard.php` | Overview |
| Message Center | `/Admin/dashboard.php` (message list) & `/Admin/detail-message.php?id=<id>` | View / manage messages |
| Team Management | `/Admin/team.php` | View / manage users |
| Edit user | `/Admin/edit-user.php?id=<id>` | Edit a team member |
| Settings | `/Admin/setting.php` | System preferences |
| Logout | `/Admin/script/logout.php` | Ends the session |

---

## Admin API / Script Endpoints

All endpoints live in `Admin/script/` and return JSON, consumed by `js/app.js` on the frontend.

| Script | Method / Params | Purpose |
|--------|------------------|---------|
| `create-account.php` | POST | Create a new user account (checks for duplicate name/email) |
| `login-account.php`  | POST | Authenticate an admin/user, start session |
| `logout.php`         | — | Destroy session and log out |
| `user.php`            | GET | Fetch all users |
| `single-user.php`     | GET `?id=` | Fetch one user by ID |
| `search-user.php`     | GET `?search=` | Search users by name/email |
| `edit-user.php`       | POST | Update a user's profile, role, or status |
| `delete-user.php`     | GET `?id=` | Delete a user by ID |
| `fetch-data.php`      | GET | Fetch all contact messages |
| `single-message.php`  | GET `?id=` | Fetch one message by ID |
| `search-data.php`     | GET `?search=` | Search messages by sender/email/subject |
| `delete-message.php`  | GET `?id=` | Delete a message by ID |
| `insert-data.php`     | POST | Insert a new contact-form submission |

All queries use PDO prepared statements with bound parameters.

---

## Screenshots

Screenshots referenced in this document live under `docs/images/`.

- `docs/images/dashboard-preview.png` — Admin sign-in screen

To add more, drop additional images into `docs/images/` and reference them the same way:

```markdown
![Description](docs/images/your-image.png)
```

---

## Known Limitations

- Session/auth guards on several admin pages (e.g. `dashboard.php`) are currently **commented out**, meaning pages can be accessed without logging in. Uncomment the `session_start()` / role-check block at the top of each admin page before deploying publicly.
- Passwords are stored using PHP's password hashing, but database credentials in `config.php` are checked into the repo — move these to environment variables before deploying to production.
- No CSRF protection or rate limiting is implemented on the form/auth endpoints.