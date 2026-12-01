# KeySpace — Login and Registration System

**2nd Laboratory Examination** · Laurenz Jillian D. Martin

| | |
|---|---|
| **Figma design** | https://www.figma.com/make/LoYFC64JzoY2Hsg2IF17jA/KeySpace-Auth-Screens?t=aYapdN7FTSxo9PZo-20&fullscreen=1 |
| **Screen recording** | [recording/keyspace-demo.mp4](recording/recording.mp4) |

KeySpace is a simple account portal with a **Login** page and a **Registration** page, designed in Figma and built with PHP and MySQL. The look follows the Figma file: a navy brand panel with the KeySpace keyhole logo on the left, and a clean light form panel with teal accents on the right. On small screens the brand panel becomes a top header band.

## Features

**Pages**
- `login.php` — "Welcome back" form (email, password)
- `register.php` — "Create an account" form (full name, email, password, confirm password)
- `dashboard.php` — members-only page shown after a successful login, with a Log out button
- Links to move between Login ("Create one") and Registration ("Log in")

**Validation (done in PHP on the server, mirrored in JavaScript for instant feedback)**
- Required fields — every field must be filled in
- Email format — checked with `filter_var(FILTER_VALIDATE_EMAIL)`
- Full name — 2–60 characters, letters, spaces, periods, apostrophes, and hyphens only
- Password — 8+ characters with an uppercase letter, a lowercase letter, a number, and a symbol; the error says exactly what is still missing
- Confirm password — must match the password
- Duplicate email — an email can only be registered once
- Wrong login — one general message for an unknown email or a wrong password

**Messages**
- Red banner and a red message under each invalid field
- Green success banners after registering, logging in, and logging out
- Values the user typed (except passwords) stay in the form after an error

**Handling user input safely**
- Passwords stored with `password_hash()` and checked with `password_verify()`
- MySQLi prepared statements for every query (no SQL injection)
- All output escaped with `htmlspecialchars()` (no HTML injection)
- CSRF token on every form; logout only accepts POST
- Session ID regenerated on login; HttpOnly, SameSite cookies
- Emails trimmed and lowercased; passwords never trimmed

**Extras from the design**
- Show / Hide password buttons
- Live password checklist on the Registration page
- "?" help button with quick tips
- Responsive layout (desktop split screen, mobile header band)

## Built with

PHP 8 · MySQL / MariaDB (XAMPP) · HTML5 · CSS3 · vanilla JavaScript · Space Grotesk (Google Fonts) · Figma

## How to run (Windows + XAMPP)

1. Copy the folder to `C:\xampp\htdocs\Martin_Laurenz_LabExam`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Go to `http://localhost/phpmyadmin` → **Import** → choose `sql/keyspace_db.sql` → **Import**.
4. Copy `config/database.sample.php` to `config/database.php` (the defaults already match XAMPP: user `root`, no password).
5. Open `http://localhost/Martin_Laurenz_LabExam/`.

## Folder structure

```text
Martin_Laurenz_LabExam/
├── assets/
│   ├── css/keyspace.css        Styles
│   ├── js/keyspace.js          Show/Hide, live validation, help card
│   └── img/keyspace-logo.svg   Logo
├── config/
│   └── database.sample.php     Database settings template
├── figma/                      Exported frames from the Figma design
├── lib/
│   ├── bootstrap.php           Session start + loads the files below
│   ├── database.php            MySQLi connection and account queries
│   ├── helpers.php             Escaping, redirects, flash notices, CSRF
│   └── validation.php          Validation rules
├── partials/
│   ├── top.php                 Page head + brand panel
│   └── bottom.php              Footer + help button
├── recording/                  Screen recording of the working system
├── sql/keyspace_db.sql         Creates the database and accounts table
├── index.php                   Redirects to Login
├── login.php
├── register.php
├── dashboard.php
└── logout.php
```
