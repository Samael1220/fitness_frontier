# Fitness Frontier — project summary & build history

This document records the features, files, and database design that make up the current **Fitness Frontier** codebase (member site + admin + coaching checkout). Use it alongside **`README.md`** for setup and architecture.

---

## Overview

| Area | Description |
|------|-------------|
| **Public / member** | Landing page, About, registration, membership plans, mock card payment, login, member dashboard. |
| **Coaching** | Members pick a **coach**, then one of that coach’s **session packages** (up to three per coach), mock payment, dashboard shows coaches, sessions remaining, and history. |
| **Admin** | Separate login; manage **coaches** (name + picture filename) and **packages** (name, session count, price), max **3 packages per coach**. |
| **Database** | Single canonical import: **`sql/fitness_frontier.sql`** (drops app tables, recreates schema, seeds reference + demo data). |

Theme: **orange and black** (`assets/css/style.css`).

---

## Files created or significantly added

### Member — coaching flow

| File | Role |
|------|------|
| `choose_coach.php` | Lists coaches from DB with photos (`pictures/*.jpg`). |
| `process_choose_coach.php` | Validates coach, stores `coaching_coach_id` in session, redirects to package step. |
| `choose_coaching.php` | Lists **`coach_packages`** for the selected coach; “Change coach” link. |
| `process_choose_coaching.php` | Creates `user_coaching_orders` row (`pending_payment`), sets `pending_coaching_order_id` session. |
| `payment_coaching.php` | Mock card form for coaching checkout. |
| `process_payment_coaching.php` | Marks order `completed`, sets `sessions_remaining` from package `session_count`, clears session keys. |
| `resume_coaching_payment.php` | Resumes latest pending coaching order → `payment_coaching.php`. |

### Member — dashboard updates

| File | Role |
|------|------|
| `dashboard.php` | Membership banners unchanged; **coaching payment pending**; **Your coaches** (photo, name, aggregated sessions left); **Avail a coach** → `choose_coach.php`; **Your coaching history** (trainer, sessions, amount, date). |

### Admin

| File | Role |
|------|------|
| `admin/login.php` | Admin sign-in form (email + password). |
| `admin/process_login.php` | Validates against **`admins`** table, sets `admin_id` / `admin_email`. |
| `admin/logout.php` | Clears admin session keys. |
| `admin/index.php` | Admin home: coach/package counts, links to management. |
| `admin/coaches.php` | List coaches; **Add coach** (name + picture filename). |
| `admin/coach_edit.php` | Edit coach, delete coach (if no orders); CRUD **packages** (max 3), per-package delete if never purchased. |
| `includes/admin_header.php` | Admin chrome, nav to site / dashboard / coaches / logout. |
| `includes/admin_footer.php` | Closing footer for admin pages. |

### Shared / config

| File | Role |
|------|------|
| `includes/init.php` | Added `require_admin()`, `current_admin_id()`, `sanitize_coach_image_filename()`, constant **`MAX_COACH_PACKAGES_PER_COACH` (3)**. |
| `includes/header.php` | **Admin** link → `admin/login.php`. |
| `index.php` | **Admin login** strip at top of `<main>`. |

### Assets & static

| Path | Role |
|------|------|
| `pictures/` | Trainer images (e.g. `trainer1.jpg` … `trainer3.jpg`); filenames must match admin / DB. |
| `pictures/.gitkeep` | Keeps folder in repo when images are local-only. |
| `assets/css/style.css` | Coach picker grid, trainer cards, admin table styles, home admin strip, admin badge. |

### SQL

| File | Role |
|------|------|
| `sql/fitness_frontier.sql` | **Single source of truth:** `DROP` app tables, `CREATE` all tables, **seed** membership plans, admin account, demo coaches, and **9 coach_packages** (3 tiers × 3 coaches). |
| `sql/migrate_*.sql` | **Deprecated stubs** — text only; full reset + seed is via `fitness_frontier.sql`. |

---

## Database schema (current)

After importing **`sql/fitness_frontier.sql`**:

| Table | Purpose |
|-------|---------|
| `membership_plans` | 3 / 6 / 12 month plans (seeded). |
| `admins` | Admin login (`admin@fitness.com` / password **`fitness`** — bcrypt in SQL). |
| `coaches` | Trainer name, `image_file`, `sort_order` (seeded with 3 demo coaches). |
| `coach_packages` | Per-coach packages: `name`, `session_count`, `price_php` (max 3 per coach in PHP). |
| `users` | Members (empty after import until registration). |
| `user_memberships` | Membership checkout + status + dates. |
| `user_coaching_orders` | Coaching checkout: `coach_id`, `package_id`, `status`, `sessions_remaining`, payment fields. |

**Re-import warning:** running `fitness_frontier.sql` **drops** the listed application tables and recreates them — **members and orders are wiped**; seeds (plans, admin, coaches, packages) are restored.

---

## User flows (member)

### Membership (unchanged conceptually)

1. Register → choose plan → mock payment → dashboard.  
2. Pending membership payment: `resume_payment.php`.  
3. Expired / missing membership: renew via `choose_membership.php`.

### Coaching

1. Dashboard → **Avail a coach** → `choose_coach.php`.  
2. Select coach → `choose_coaching.php` (packages for that coach only).  
3. `process_choose_coaching.php` → `payment_coaching.php` → `process_payment_coaching.php` → dashboard.  
4. Pending coaching payment: `resume_coaching_payment.php`.

**Sessions remaining:** Set to the package’s `session_count` on successful payment. The app does not yet decrement sessions after visits; that can be added later.

---

## Admin flows

1. **Admin login:** `admin/login.php` or **Admin** in site header / **Admin login** on home.  
2. **Credentials (seeded):** `admin@fitness.com` / `fitness`.  
3. **Coaches:** Add/list on `admin/coaches.php`; **Edit** opens `admin/coach_edit.php`.  
4. **Packages:** On coach edit — add (if fewer than 3), update name/sessions/price, delete if no purchases.  
5. **Delete coach:** Allowed only if the coach has **no** `user_coaching_orders`.  
6. **Delete package:** Allowed only if **no** orders reference that package.

Picture files must exist under **`pictures/`** and use safe names (letters, numbers, `._-`, image extension) enforced by `sanitize_coach_image_filename()` in `includes/init.php`.

---

## Security notes (unchanged spirit)

- Member and admin passwords: `password_hash()` / `password_verify()`.  
- Output escaped with `h()`.  
- PDO prepared statements for user-driven input.  
- Card data is mock only; last four digits stored for display.

---

## Summary checklist

- [x] Member coaching: choose coach → packages → mock payment → dashboard state + history.  
- [x] Per-coach packages in DB (`coach_packages`), max 3 per coach.  
- [x] Admin area: coaches + packages CRUD, separate session from members.  
- [x] Landing / header entry points for admin login.  
- [x] Trainer photos via `pictures/` filenames stored in DB.  
- [x] Consolidated **`sql/fitness_frontier.sql`** with schema + seeds.  
- [x] Legacy migrate SQL files reduced to deprecation notices.

For day-to-day setup steps, see **`README.md`**.
