# Test plan

Automated: `php tests/tier_test.php` (XAMPP: `C:\xampp\php\php.exe tests\tier_test.php`). Also lint every file: `php -l file.php`.
Manual tests: fill the **Result** column yourself when you run them, with date and PASS/FAIL. Do not submit blank results.

| # | Test | Steps | Expected | Result |
|---|------|-------|----------|--------|
| 1 | Register | Join with valid details | Lands on My points with 0 points | |
| 2 | Duplicate email | Register same email again | Error message, no second account | |
| 3 | Short password | Register with 5 characters | Error shown | |
| 4 | Valid code | Admin makes 5 codes of 10 pts; customer enters one | +10 points, activity row added | |
| 5 | Code reuse | Enter same code again | "already used", points unchanged | |
| 6 | Lowercase/no dashes | Enter a code in lowercase without dashes | Accepted | |
| 7 | Brute force | Enter 5 wrong codes, then a valid one | Paused for 10 minutes | |
| 8 | Silver bonus | Customer reaches 500 lifetime points, enters 10-pt code | +11 points | |
| 9 | Claim reward | Claim reward with enough points | Points drop by cost, stock drops by 1, claim appears in admin | |
| 10 | Not enough points | Claim a reward above balance | Button disabled; forced POST is rejected | |
| 11 | Last item | Stock 1, two customers claim | Only one succeeds | |
| 12 | Cancel claim | Admin sets claim to cancelled | Points refunded, stock +1, refund row in history | |
| 13 | Access control | Customer opens /admin.php; logged-out user opens /dashboard.php | 403; redirect to login | |
| 14 | CSV | Admin downloads a batch CSV | File has code,points rows | |
| 15 | Mobile layout | Open at 375px width | No horizontal scroll, glass panels readable | |
