# AI log

Tool used: Claude (chat). Entries 1-3 describe what actually happened; **edit entries 4 onward to match your own real prompts** and add anything you changed after testing.

## 1. Brief to design
**Prompt:** Pasted the brief; asked for a PHP + phpMyAdmin app as a zip, glass UI, not AI-looking.
**Result:** AI proposed codes printed in boxes, points, tiers, reward catalogue, admin. I accepted this model because it fits "physical products sold in boxes".
**My decision:** Kept tiers on lifetime points so spending never demotes a customer.

## 2. AI was wrong: admin password hash was empty
**What happened:** The seed SQL needs a bcrypt hash. The AI's script called `php` and Python `bcrypt`; neither existed in its sandbox, so the hash silently came out empty and the admin could never log in.
**How noticed:** The command output showed `php: not found` and a Python `ModuleNotFoundError`, and grepping the SQL showed an empty hash value.
**Fix:** Generated a `$2y$` bcrypt hash another way and re-checked the SQL. Lesson: verify generated values, not just that the command finished.

## 3. AI was wrong: syntax check never ran
**What happened:** The AI looped `php -l` over every file to check syntax, but PHP was not installed, so it checked nothing, and the first summary could be read as "checked".
**How noticed:** Output contained `php: not found` eight times.
**Fix:** The AI admitted the code was unlinted. I run `php -l` on every file and the tests in TEST_PLAN.md myself, and record results there.

## 4-6. Add your own
Suggested entries if they are true for you: asking the AI for the repo documents; a bug you found while clicking through the app and how you fixed it; a design change you directed (for example colours, tier numbers). Include the prompt, what the AI produced, and what you changed.
