# 🌱 SparkleSprout — Kids Learning Platform

A **fully original**, premium educational website for children ages 3–10. Built with HTML5, CSS3, JavaScript, PHP, and MySQL.

![Theme](https://img.shields.io/badge/Theme-Magical%20Learning-yellow)
![PHP](https://img.shields.io/badge/PHP-7.4+-purple)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-blue)

---

## ✨ Features

| Section | Description |
|---------|-------------|
| 🏠 Home | Animated hero, mascot, floating clouds & stars |
| 🔐 Auth | Register, login, sessions, password hashing |
| 🔤 Alphabet | 26 interactive cards + speech synthesis |
| 🔢 Numbers | 1–10 with counting visuals |
| 🐾 Animals | Flip cards + animal sounds |
| 🎨 Colors | Color boxes + matching game |
| 🎮 Games | Memory, balloon pop, color match, puzzle |
| 🧠 Quiz | Multiple choice, scores saved to MySQL |
| ✏️ Drawing | Canvas with colors, brush, download |
| ⭐ Rewards | Stars, badges, progress bar |
| 👨‍👩‍👧 Parent Dashboard | Progress, quiz scores, activity log |
| 🔐 Admin Panel | Users, questions, scores, content |

---

## 📁 Project Structure

```
sparklesprout-kids/
├── index.php              # Home page
├── login.php / signup.php # Authentication
├── alphabet.php           # ABC learning
├── numbers.php            # Number learning
├── animals.php            # Animal flip cards
├── colors.php             # Color learning + game
├── games.php              # Mini games arcade
├── quiz.php               # Interactive quiz
├── drawing.php            # Drawing canvas
├── rewards.php            # Star rewards & badges
├── parent-dashboard.php   # Parent progress view
├── css/                   # main.css, animations.css
├── js/                    # main.js, games.js, quiz.js, etc.
├── images/                # SVG assets
├── sounds/                # Optional audio files
├── includes/              # PHP config, DB, auth, header/footer
├── api/                   # JSON endpoints
├── admin/                 # Admin panel
└── database/              # schema.sql, setup scripts
```

---

## 🚀 Setup Instructions (XAMPP / WAMP / Laragon)

### 1. Install requirements

- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP 7.4+)
- Or WAMP / Laragon on Windows

### 2. Copy project

Copy the `sparklesprout-kids` folder to your web server directory:

- **XAMPP:** `C:\xampp\htdocs\sparklesprout-kids`
- **WAMP:** `C:\wamp64\www\sparklesprout-kids`
- **Laragon:** `C:\laragon\www\sparklesprout-kids`

### 3. Create the database

1. Start **Apache** and **MySQL** in XAMPP Control Panel
2. Open **phpMyAdmin**: http://localhost/phpmyadmin
3. Click **Import** → Choose `database/schema.sql` → Click **Go**

This creates:
- Database: `sparklesprout_db`
- Tables: `users`, `admin`, `quiz_scores`, `activities`, `quiz_questions`
- Sample quiz questions + default admin user

### 4. Configure database connection

Edit `includes/config.php` if your MySQL credentials differ:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // default XAMPP user
define('DB_PASS', '');          // default XAMPP password is empty
define('DB_NAME', 'sparklesprout_db');
```

### 5. Set admin password (recommended)

Open in browser **once**:

```
http://localhost/sparklesprout-kids/database/setup-admin.php
```

This sets admin password to **admin123**. **Delete `setup-admin.php` after running.**

**Admin login:** http://localhost/sparklesprout-kids/admin/login.php

| Field | Value |
|-------|-------|
| Username | `admin` |
| Password | `admin123` (after running setup script) |

> If you skip setup, try password: `password` (default hash in schema.sql)

### 6. Open the website

```
http://localhost/sparklesprout-kids/
```

### 7. Create a parent/child account

1. Go to **Sign Up**
2. Enter child name, parent email, password
3. **Log in** and explore!

---

## 🗄 Database Tables

### `users`
| Column | Type |
|--------|------|
| id | INT PK |
| name | VARCHAR(100) |
| email | VARCHAR(150) UNIQUE |
| password | VARCHAR(255) hashed |
| total_stars | INT |
| created_at | TIMESTAMP |

### `quiz_scores`
| Column | Type |
|--------|------|
| id | INT PK |
| user_id | FK → users |
| score | INT |
| stars | INT |
| created_at | TIMESTAMP |

### `activities`
| Column | Type |
|--------|------|
| id | INT PK |
| user_id | FK → users |
| activity_type | VARCHAR(50) |
| activity_name | VARCHAR(120) |
| stars_earned | INT |
| completed_at | TIMESTAMP |

### `admin`
| Column | Type |
|--------|------|
| id | INT PK |
| username | VARCHAR(80) UNIQUE |
| email | VARCHAR(150) |
| password | VARCHAR(255) hashed |

---

## 🎨 Design Highlights

- **Original mascot** "Sprout" — SVG star creature
- **Glassmorphism** cards with blur effects
- **Floating** clouds, balloons, stars, shapes
- **Google Fonts:** Fredoka + Baloo 2
- **Color palette:** Yellow, Sky Blue, Pink, Purple, Orange
- **Fully responsive** — mobile, tablet, desktop

---

## ⚡ JavaScript Features

- Web Speech API for letter/number pronunciation
- Web Audio API sound effects
- 4 mini games with score & timer
- Quiz engine with progress bar
- HTML5 Canvas drawing + PNG download
- Scroll reveal animations
- Activity tracking API

---

## 🔒 Security Notes

- Passwords hashed with `password_hash()` (bcrypt)
- Prepared statements for SQL queries
- Session-based authentication
- Input sanitization on forms
- Delete `database/setup-admin.php` after use
- Change default admin password in production

---

## 🛠 Troubleshooting

| Problem | Solution |
|---------|----------|
| Database connection failed | Check MySQL is running; verify `config.php` credentials |
| Blank page / PHP errors | Enable errors in `php.ini`: `display_errors = On` |
| CSS/JS not loading | Confirm project is in `htdocs` and URL path is correct |
| Quiz shows no questions | Import `schema.sql`; check `quiz_questions` table in phpMyAdmin |
| Speech not working | Use Chrome/Edge; requires HTTPS or localhost |
| Admin login fails | Run `database/setup-admin.php` once |

---

## 📄 License

Created as an original educational project. Free to use and modify for learning purposes.

**Made with 💛 for curious little explorers!**
