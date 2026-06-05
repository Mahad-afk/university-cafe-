# TSU Cafe (PHP + MySQL) — CMS

A small role-based CMS built around a campus cafeteria scenario.

Implements every rubric item: email-verified registration, file uploads
with sanitisation + DB record, role-based CRUD (student / chef / admin),
OOP back-end, secure HTTP-only sessions with idle timeout, prepared
statements, hashed passwords, CSRF tokens, and admin file logging.

## Quick start (XAMPP on Windows)

1. **Extract** to `C:\xampp\htdocs\uni-cafe\` so `index.php` sits directly inside.
2. **Start** Apache and MySQL.
3. **Import the database**: open <http://localhost/phpmyadmin>, click *Import*,
   choose `sql/schema.sql`, run.
4. Open <http://localhost/uni-cafe/>.
5. Make sure `uploads/` and `logs/` are writable by the web server
   (on XAMPP this is the default).

## Demo accounts (password: `password`)

| Role    | Email             |
|---------|-------------------|
| Student | student@tsu.edu.ge   |
| Chef    | chef@tsu.edu.ge      |
| Admin   | admin@tsu.edu.ge     |

Newly registered students must verify their email before they can sign in
(the verification link is displayed on the signup screen — no real mail
server is needed for the demo).

## Rubric mapping

| Rubric requirement | Where it lives |
|---|---|
| Registration + email-tied verification | `register.php`, `verify.php`, `classes/Auth.php` |
| File upload + DB record | `profile.php`, `classes/FileUploader.php`, table `user_files` |
| Role-based CRUD (3 roles) | `admin/users.php`, `admin/menu.php`, `chef/index.php` |
| Friendly UI | `assets/css/style.css` (BEM), all pages |
| ≥4 tables + 1:N and N:N | `sql/schema.sql` (users/orders 1:N; orders↔menu_items N:N via order_items) |
| Admin writes & views info about users in a file | `admin/users.php` + `admin/logs.php` + `logs/admin.log`, `logs/user_notes.log` |
| OOP + sessions/cookies | `classes/`, secure cookies + idle timeout in `includes/config.php` |

## Security checklist

- Prepared statements everywhere (PDO, `EMULATE_PREPARES=false`)
- Passwords hashed with `password_hash` / `password_verify`
- CSRF token on every POST form, `hash_equals` comparison
- HTTP-only, SameSite=Lax session cookies; `session_regenerate_id` on login
- 30-minute idle session timeout
- Uploads: MIME sniffed with `finfo`, allow-list (jpg/png/webp/gif/pdf),
  2 MB cap, random stored filename, original name sanitised
- Role-based page protection via `Auth::requireRole()`
- Friendly error messages — no DB internals exposed to the user
- All output escaped with `htmlspecialchars`

## File layout

```
uni-cafe/
├── admin/        index, menu CRUD, users CRUD, log viewer
├── api/          place_order endpoint
├── assets/       BEM stylesheet + JS cart
├── chef/         kitchen dashboard
├── classes/      Database, Auth, User, FileUploader, Logger (OOP)
├── includes/     config, db, auth helpers, header/footer
├── logs/         admin.log, user_notes.log (created at runtime)
├── sql/          schema.sql
├── uploads/      user uploads (created at runtime)
└── *.php         public pages
```
