# Architecture

## Stack and why
- **PHP 8 (no framework):** required by the assignment; every page is one readable file, so each decision can be explained.
- **MySQL/MariaDB via PDO:** points are money-like, so I need transactions and row locks. phpMyAdmin (XAMPP) imports `database.sql` directly.
- **Plain CSS:** one stylesheet with `backdrop-filter` for the glass effect; no build step.
- **No JavaScript framework:** the only JS is a confirm dialog and an auto-submitting status select.

## Data model
```mermaid
erDiagram
  users ||--o{ transactions : has
  users ||--o{ redemptions : makes
  users ||--o{ box_codes : redeems
  rewards ||--o{ redemptions : "claimed in"
  users { int id PK
    string email UK
    string role
    int points
    int lifetime_points }
  box_codes { int id PK
    string code UK
    int points
    string batch
    int redeemed_by FK }
  rewards { int id PK
    string title
    int cost
    int stock
    bool active }
  redemptions { int id PK
    int user_id FK
    int reward_id FK
    int cost
    string status }
  transactions { int id PK
    int user_id FK
    string type
    int points }
```
`points` is the spendable balance; `lifetime_points` only grows and decides the tier. `transactions` is the ledger that explains every change to `points`.

## Redeeming a box code
```mermaid
sequenceDiagram
  Customer->>dashboard.php: submit code
  dashboard.php->>MySQL: BEGIN; SELECT code FOR UPDATE
  alt unknown or used
    dashboard.php->>MySQL: ROLLBACK
    dashboard.php-->>Customer: error (wrong guesses counted)
  else valid
    dashboard.php->>MySQL: mark code used, add points, write ledger row
    dashboard.php->>MySQL: COMMIT
    dashboard.php-->>Customer: points added (tier bonus applied)
  end
```
## Files
`config.php` (DB, session, helpers, page layout) · `login/register/logout.php` · `dashboard.php` (customer) · `rewards.php` · `admin.php` · `assets/style.css` · `database.sql`.
