# Fitness Frontier — Project documentation

Local mock gym website: landing pages, member registration, membership checkout with mock credit card, login, **member dashboard**, **personal coaching checkout** (pick a coach → session packages → mock payment), and an **admin dashboard** to manage coaches and their packages. Theme: **orange and black**.

A detailed changelog of features and files lives in **[`docs/PROJECT_SUMMARY.md`](docs/PROJECT_SUMMARY.md)**.

---

## Tech stack

- **PHP** (server-rendered pages, sessions, PDO)
- **MySQL** (via XAMPP)
- **HTML / CSS** (no frontend framework)

---

## Requirements

- [XAMPP](https://www.apachefriends.org/) (or similar) with **Apache** and **MySQL** enabled
- PHP with PDO MySQL extension (included by default in XAMPP)

---

## Quick setup

1. Place the project under your web root (e.g. `htdocs/Fitness_Frontier`).
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Import the database:
   - Open phpMyAdmin → **Import** → choose **`sql/fitness_frontier.sql`**, or  
   - From a terminal:  
     `mysql -u root -p < sql/fitness_frontier.sql`  
     (omit `-p` if your root user has no password.)
   - **Note:** This script **drops** the app tables and recreates them with **seed data** (membership plans, admin login, demo coaches, and session packages). Existing **users and orders will be removed** on re-import.
4. If MySQL credentials differ from the defaults, edit **`config/database.php`**:  
   `$DB_HOST`, `$DB_NAME`, `$DB_USER`, `$DB_PASS`
5. Add trainer images under **`pictures/`** using the filenames you set in admin (seed uses `trainer1.jpg`, `trainer2.jpg`, `trainer3.jpg`).
6. In a browser, open:  
   `http://localhost/Fitness_Frontier/`  
   (adjust the path if your folder name or virtual host differs.)

---

## Admin login (seeded)

- **URL:** `admin/login.php` (also linked as **Admin** in the site header and **Admin login** on the home page).
- **Email:** `admin@fitness.com`
- **Password:** `fitness`

Admins manage **coaches** (name + picture filename) and up to **three session packages** per coach (name, session count, price in PHP).

---

## File structure

### Public / member

| Path | Purpose |
|------|--------|
| `index.php` | Landing: intro, membership + coaching sections, **Admin login** strip, CTAs. |
| `about.php` | About page (Lorem ipsum). |
| `login.php` | Member login. |
| `process_login.php` | Validates member credentials → dashboard. |
| `logout.php` | Ends session → home. |
| `register.php` | New member registration. |
| `process_register.php` | Creates user, logs in → plan selection. |
| `choose_membership.php` | Pick membership plan (from DB). |
| `process_choose_membership.php` | Pending membership checkout → payment. |
| `payment.php` | Mock membership card payment. |
| `process_payment.php` | Activates membership, sets dates and card last four. |
| `resume_payment.php` | Resume pending **membership** payment. |
| `dashboard.php` | Member home: membership status, **coaching** pending/active/history, **Avail a coach**. |
| `choose_coach.php` | Pick a trainer (photos from `pictures/`). |
| `process_choose_coach.php` | Stores chosen coach in session. |
| `choose_coaching.php` | Pick session package for that coach. |
| `process_choose_coaching.php` | Pending **coaching** order → payment. |
| `payment_coaching.php` | Mock **coaching** card payment. |
| `process_payment_coaching.php` | Completes coaching order, sets `sessions_remaining`. |
| `resume_coaching_payment.php` | Resume pending **coaching** payment. |

### Admin (`admin/`)

| Path | Purpose |
|------|--------|
| `admin/login.php` | Admin sign-in. |
| `admin/process_login.php` | Validates admin → session. |
| `admin/logout.php` | Clears admin session. |
| `admin/index.php` | Admin dashboard overview. |
| `admin/coaches.php` | List / add coaches. |
| `admin/coach_edit.php` | Edit coach; add/edit/delete packages (max 3 per coach). |

### Includes & config

| Path | Purpose |
|------|--------|
| `config/database.php` | PDO singleton `db()`, connection settings. |
| `includes/init.php` | Session, `db`, `h()`, `require_login()`, `current_user_id()`, `require_admin()`, `current_admin_id()`, image filename helper, `MAX_COACH_PACKAGES_PER_COACH`. |
| `includes/header.php` | Public header: **Admin**, About, Login / Dashboard / Avail membership. |
| `includes/footer.php` | Site footer. |
| `includes/admin_header.php` | Admin layout header + nav. |
| `includes/admin_footer.php` | Admin layout footer. |

### Assets & SQL

| Path | Purpose |
|------|--------|
| `assets/css/style.css` | Global styles, coach picker, trainer cards, admin tables, home admin strip. |
| `pictures/` | Trainer image files (filenames referenced in admin / DB). |
| `sql/fitness_frontier.sql` | **Full schema + seeds** (see below). |
| `sql/migrate_*.sql` | Deprecated placeholders — use `fitness_frontier.sql` for a full reset. |
| `docs/PROJECT_SUMMARY.md` | Extended build history and feature list. |

---

## Database (`sql/fitness_frontier.sql`)

Single import file: drops application tables, creates schema, inserts seeds.

### `membership_plans`

| Name | Duration | Price (PHP) |
|------|----------|-------------|
| 3 Months | 3 months | ₱6,000 |
| 6 Months | 6 months | ₱9,000 |
| 12 Months | 12 months | ₱14,000 |

### `admins`

- Seeded account: `admin@fitness.com` (password `fitness`, hashed in SQL).

### `coaches` (demo seed)

- Example trainers with `trainer1.jpg` … `trainer3.jpg` — editable or removable in admin.

### `coach_packages` (demo seed)

- Up to **three** packages **per coach** (enforced in PHP).  
- Demo data: each coach gets **Starter** (6 sessions, ₱5,000), **Regular** (11, ₱9,000), **Intensive** (18, ₱13,000).

### `users`

- Members created via registration (empty after fresh import).

### `user_memberships`

- `status`: `pending_payment` | `active` | `expired` | `cancelled`  
- `start_date`, `end_date`, `card_last_four`, `paid_at`, etc.

### `user_coaching_orders`

- Links `user_id`, `coach_id`, `package_id` (`coach_packages`).  
- `status`: `pending_payment` | `completed` | `cancelled`  
- `sessions_remaining` set on successful payment (not decremented by a “visit” flow yet).

---

## User flows

### New member (Avail membership)

1. **Avail membership** → `register.php`  
2. `process_register.php` → logged in  
3. **Choose plan** → `choose_membership.php` → `process_choose_membership.php`  
4. **Mock payment** → `payment.php` → `process_payment.php`  
5. **Dashboard**

### Personal coaching (member)

1. **Avail a coach** → `choose_coach.php`  
2. **Session package** → `choose_coaching.php` → `process_choose_coaching.php`  
3. **Mock payment** → `payment_coaching.php` → `process_payment_coaching.php`  
4. **Dashboard** — active coaches (sessions left), history, pending coaching payment if abandoned.

### Pending payments

- **Membership:** dashboard banner → `resume_payment.php` → `payment.php`  
- **Coaching:** dashboard banner → `resume_coaching_payment.php` → `payment_coaching.php`

### Returning member

- **Login** → `dashboard.php`  
- Expired membership messaging + **Avail / renew membership** → `choose_membership.php`  
- Expired **active** memberships flip to `expired` on dashboard load (per user).

### About

- Header / hero → `about.php`

---

## Security notes (mock project)

- Passwords: `password_hash()` / `password_verify()` (members and admins).  
- Output escaped with `htmlspecialchars` via `h()`.  
- SQL uses prepared statements where user input is involved.  
- Card data is **not** sent to a real gateway; only the last four digits are stored for display.

---

## Theme

- **Colors:** dark background, orange accents (`#ff6b00` and related variables in `assets/css/style.css`).  
- **Branding:** “Fitness Frontier” wordmark in the header.

---

## Summary

- Orange/black public site with membership and coaching pricing (**₱**).  
- Full **member** registration → membership → mock payment → dashboard.  
- **Coaching:** choose coach → per-coach packages → mock payment → dashboard (trainers, sessions left, history).  
- **Admin** area for coaches and packages (max three packs per coach).  
- **One SQL file** for schema + seeds: **`sql/fitness_frontier.sql`**.  
- More detail: **`docs/PROJECT_SUMMARY.md`**.

For database connection only, edit **`config/database.php`**.
