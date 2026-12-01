# Assumptions

1. **How customers earn:** each sold box has a unique, single-use code printed inside the lid. The factory prints codes from a CSV the admin downloads. Customers cannot earn points any other way.
2. **Points per box:** set per batch by the admin (default 10), because different products can be worth different amounts.
3. **Tiers:** Bronze (0), Silver (500), Gold (1,500) based on *lifetime* points, so spending points never lowers a tier. Silver earns +10% and Gold +25% on each code. These numbers are placeholders the owner can change in `tier()` in `config.php`.
4. **Rewards:** physical or experience rewards with a point cost and limited stock, fulfilled manually by the factory (status: pending, shipped, cancelled).
5. **Cancelling a claim** refunds the points and returns the item to stock. Cancelled is final.
6. **Fraud:** codes are random 12-character strings from 32 symbols (about 1.15 x 10^18 combinations), so guessing is impractical. After 5 wrong codes in 10 minutes a user is paused. Per-session limiting is a simplification; production should limit per account/IP in the database.
7. **Accounts:** email + password (8+ characters). No email verification or password reset in this version.
8. **Admin:** a single admin role created by the seed data (`admin@boxback.local` / `admin123`). Must be changed before real use.
9. **Points do not expire** and are not transferable.
10. **Scope:** no payments, no shipping address capture (the factory contacts the customer), no multi-language, one factory.
11. **Stack:** plain PHP 8 + MySQL/MariaDB (PDO prepared statements, password_hash, CSRF tokens, transactions with row locks to stop double redemption).
12. **Fonts** load from Google Fonts; offline it falls back to system fonts.
