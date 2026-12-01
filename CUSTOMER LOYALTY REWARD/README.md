# Boxback: Customer Loyalty Rewards

A loyalty system for a factory that sells products in boxes. Each box has a unique code inside; customers enter it to earn points, move up Bronze/Silver/Gold tiers and spend points on rewards. The factory owner generates code batches, manages rewards and fulfils claims.

**Deployed link:** none yet (add one here if you deploy).

## Tech stack
PHP 8, MySQL/MariaDB (PDO), plain CSS (glass effect with `backdrop-filter`). See ARCHITECTURE.md.

## Setup and run (XAMPP + VS Code)
1. Install XAMPP; start **Apache** and **MySQL**.
2. Put this folder at `C:\xampp\htdocs\boxback` and open it in VS Code. If you keep a different folder name, use that name in the URL in step 5.
3. Copy `.env.example` to `.env` and set `DB_PASS` if your MySQL root has a password (a fresh XAMPP has none; if `.env` is missing, defaults are used).
4. In http://localhost/phpmyadmin choose **Import**, select `database.sql`, click **Import**.
5. Visit http://localhost/boxback/. For the current folder name `CUSTOMER LOYALTY REWARD`, visit http://localhost/CUSTOMER%20LOYALTY%20REWARD/ instead.
6. Admin: `admin@boxback.local` / `admin123` (change it). Make codes in Admin, then register a customer and enter one.

## Tests
`php tests/tier_test.php` and the manual plan in `tests/TEST_PLAN.md`.

## Docs
ASSUMPTIONS.md · ARCHITECTURE.md · AI_LOG.md
