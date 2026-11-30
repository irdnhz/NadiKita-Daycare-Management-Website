# NadiKita – Management Website

**An AI-Powered Multimodal Child Welfare Analytics and Early-Warning Risk Monitoring System for Daycare Centres**

Final Year Project, BIIT 4321 (FYP 1), Semester 1 2026/2027.

This repository holds the **Daycare Management Website**, used by daycare staff and management. It records the daily operations of a centre and lets management review alerts and document what was done about them.

> NadiKita is a **decision-support system**. It never decides that abuse or neglect has occurred. Alerts are indicators for human review.

---

## Features

| Module | What it does |
|---|---|
| **Login and roles** | Real login with two roles, Management and Staff. Roles are enforced on the server, not just hidden in the menu. |
| **Dashboard** | Children present, staff on duty, staff-to-child ratio, room occupancy, alert counts, and a red banner for unresolved high-risk alerts. |
| **Children** | Add, edit, search, deactivate and reactivate simulated child profiles. Records are kept, never deleted. |
| **Attendance** | Check in and check out with timestamps, live time attended, and undo for mistakes. |
| **Smart suggestions** | Rule-based prompts such as "no staff on duty in a room", "ratio above target", "long stay" and "not arrived". They only suggest, and people decide. |
| **Daily records** | Activities (meals and naps), staffing and live occupancy, and concerns linked to the caregiver on duty. |
| **Alerts (Management only)** | Review each alert with a status (New, Under Review, Resolved), an outcome, an explanation and a follow-up action. The original alert is never edited, and each review is added as a new entry. |

### Roles

| Role | Dashboard | Children | Attendance | Daily records | Alerts |
|---|---|---|---|---|---|
| Management | Yes | Yes | Yes | Yes | Yes |
| Staff | Yes | Yes | Yes | Yes | No (403) |

---

## Built with

- **Backend:** Laravel 12 (PHP 8.2)
- **Database:** MySQL (XAMPP)
- **Frontend:** Blade templates, HTML, CSS and a little JavaScript
- **Fonts:** Fraunces and DM Sans (Google Fonts)
- **Colours:** Peach `#E9A995`, Sage `#8FA58A`, Soft Peach `#F6DCCB`, Cream `#FFF8EF`, Dark Olive `#455447`. Red `#C94A3F` is used only for urgent alerts.

---

## Running it locally

**You need:** PHP 8.2 or higher, Composer, and MySQL (for example XAMPP).

```bash
git clone https://github.com/YOUR-USERNAME/nadikita-management.git
cd nadikita-management
composer install
copy .env.example .env
php artisan key:generate
```

1. Start **MySQL** in XAMPP.
2. In phpMyAdmin, create an empty database named `nadikita_management` (collation `utf8mb4_unicode_ci`).
3. Open `.env` and set:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nadikita_management
DB_USERNAME=root
DB_PASSWORD=
```

4. Create the tables and demo data, then start the server:

```bash
php artisan migrate --seed
php artisan serve
```

Open **http://127.0.0.1:8000**.

To reset to fresh demo data at any time (this erases everything you added):

```bash
php artisan migrate:fresh --seed
```

### Demo accounts

| Role | Email | Password |
|---|---|---|
| Management | management@nadikita.my | demo1234 |
| Staff | staff@nadikita.my | demo1234 |

These are for local demonstration only. Do not deploy them as they are.

---

## Project structure

| Path | Purpose |
|---|---|
| `routes/web.php` | All page addresses and which roles may open them |
| `app/Http/Controllers/` | Page logic: Auth, Dashboard, Child, Attendance, Record, Alert |
| `app/Http/Middleware/EnsureRole.php` | Blocks pages by role |
| `app/Models/` | Database tables as PHP classes |
| `app/Support/Suggestions.php` | The smart-suggestion rules |
| `config/nadikita.php` | Room names, capacities and target staff-to-child ratios |
| `database/migrations/` | Table designs |
| `database/seeders/` | Demo data |
| `resources/views/` | Blade pages and layout |
| `public/css/app.css` | All styling |

### Settings you can adjust

- **Rooms and ratios:** `config/nadikita.php`
- **Long-stay hours and late-arrival time:** the top of `app/Support/Suggestions.php`

These are prototype values and should match the childcare guidelines cited in the report.

---

## Data and privacy

- The prototype uses **simulated data only**. No real children's records are collected.
- Passwords are stored as hashes. Forms are protected against cross-site request forgery.
- Access is limited by role. Alerts are visible to Management only.

---

## Status

| Part | Status |
|---|---|
| Management and Staff website | Working prototype (FYP 1) |
| Alerts from the AI models (audio distress CNN and Isolation Forest) | Planned. Alerts are currently demo data. |
| Independent third-party reviewer website | Planned for FYP 2 |
| Parent mobile app (Flutter) | Planned for FYP 2 |

---

## Team

- Nur Irdinah binti Mohd Zamani: database and management website
- Wan Nur Hanees binti Wan Shukri: detection and machine learning

## Credits

- Fonts: Fraunces and DM Sans, via Google Fonts (SIL Open Font License)
