# Test Report – AirAsia Rewards Redemption System (HW3 and HW4)

**Environment:** PHP built-in server started with the router (`php -S 0.0.0.0:8000 router.php`), using the SQLite database `database/rewards.db` built from `schema.sql` and `seed.sql`.

**Database queries:** SQL checks use the command-line helper, for example `php tests/query.php "SELECT * FROM REDEMPTION"`.

This report has three parts:

- **Part A – HW3 development test run:** performed by Claude (AI assistant) on November 15, 2026, on a local PHP built-in server.
- **Part B – HW4 development test run:** performed by Claude on November 28, 2026, on a local PHP built-in server, in the same order as the Part C procedure and starting from a freshly built database.
- **Part C – GitHub Codespaces confirmation run:** performed by me. This confirmation run was completed on November 28, 2026, with results and testing limitations documented below.

Parts A and B record the results Claude observed. Part C results are recorded only after I run the tests myself.

## Part A – HW3 development test run (Claude, November 15, 2026)

On a freshly built database, the card added in T04 receives Card ID 21.

| Test ID | Test | Steps and input | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| T01 | Validation test harness | Open `/tests/validation-tests.php`. | Every test shows PASS: valid data, blank Card Name, altered Card Type, zero Card Value, negative Card Value, invalid Points Required, valid card ID, invalid card ID. No database records change. | All 8 tests displayed PASS ("8 of 8 tests passed"). The GIFTCARD count stayed at 20. | PASS |
| T02 | View Gift Card List | Open `/card-list.php`. Click a card name. Click "Add Gift Card" in the navigation. | All 20 seeded cards appear with image, Card Name, and Points Required. Card names link to `card-details.php?card_id=...`. The navigation link opens `card-add.php`. | 20 cards displayed with image, name, and points. "Bookstore Gift Card" opened `card-details.php?card_id=2`. "Add Gift Card" opened `card-add.php`. | PASS |
| T03 | View Gift Card Details | Open `/card-details.php?card_id=1`. | Read-only details for Coffee Shop Gift Card: Card ID 1, Food & Beverage, $10.00, 1,000 points, with the image and links to Update, Delete, and Return to Gift Card List. | Displayed Card ID 1, Coffee Shop Gift Card, Food & Beverage, $10.00, 1,000, the image, and all three links. | PASS |
| T04 | Add Gift Card | On `card-add.php` enter Card Name "Night Market Food Gift Card", Card Type "Food & Beverage", Card Value 12.50, Points Required 1250. Click Submit. | Redirects to `card-list.php`. The new card appears in the list and in the GIFTCARD table. | Redirected to `card-list.php`. "Night Market Food Gift Card" appeared in the list. The GIFTCARD table contained cardId 21 with Food & Beverage, 12.5, 1250. Count went from 20 to 21. | PASS |
| T05 | Update Gift Card | Open the new card's details and click "Update Gift Card". Confirm the form is prepopulated. Change Card Name to "Night Market Gift Card", Card Type to "Travel", Card Value to 15, Points Required to 1500. Click Submit. | The form shows the existing values. After Submit, redirects to `card-details.php?card_id=21` showing the updated values. The GIFTCARD record is updated. | The form showed "Night Market Food Gift Card", Food & Beverage selected, 12.50, 1250. After Submit it redirected to `card-details.php?card_id=21` showing Night Market Gift Card, Travel, $15.00, 1,500. The database row matched. | PASS |
| T06 | Delete Gift Card | From the card's details page click "Delete Gift Card". Review the confirmation page, then click "Confirm Delete". | The confirmation page identifies the card. Opening the page (GET) does not delete it. After "Confirm Delete" (POST), redirects to `card-list.php` and the card is removed. | The confirmation page showed the card's ID, name, type, value, and points. After opening the page, the record still existed. After Confirm Delete it redirected to `card-list.php`. The record was removed and the count returned to 20. The old ID then showed "Gift card not found." | PASS |
| T07 | Invalid or altered input handling | Bypass browser checks (remove `required` in browser developer tools, or send the request with `curl`) and submit to `card-add.php` and `card-update.php?card_id=1`: blank name; name over 100 characters; Card Type "Free Flights"; Card Value 0, -5, and "ten"; Points Required 12.5, 0, and -100; all fields empty; a Card Name containing `<script>alert(1)</script>`; a field sent as an array (`cardName[]=x`). | Each invalid submission redisplays the form with a specific error message and saves nothing. Entered text is shown escaped, not run as HTML. | Each case showed the matching error message (for example, "Select a valid Card Type." and "Card Value must be a positive number."). The GIFTCARD count stayed at 20 and card 1 was unchanged. The script text was shown escaped as `&lt;script&gt;`. The array case failed on the first run; see Defect D01. After the fix it showed "Card Name is required." | PASS (after fix) |
| T08 | Invalid Gift Card identifier handling | Open `card-details.php`, `card-update.php`, and `card-delete.php` with `card_id` = abc, -3, 0, 1.5, `1 OR 1=1`, missing, an array (`card_id[]=1`), and 9999. | Malformed IDs show "Invalid gift card ID." A well-formed ID with no record (9999) shows "Gift card not found." Nothing is changed or deleted. | All three pages showed "Invalid gift card ID." for every malformed value and "Gift card not found." for 9999. No records changed. | PASS |

## Part B – HW4 development test run (Claude, November 28, 2026)

Tests were run in this order, starting from a freshly built database:

- **Starting balances:** pjones (account 2) 3,500; mgarcia (account 3) 48,000.
- **Gift card costs:** Coffee Shop Gift Card (card 1) 1,000; Department Store Gift Card (card 9) 7,500; Hotel Stay Gift Card (card 16) 10,000.

| Test ID | Test | Steps and input | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| T27 | PHP syntax validation | Run `php -l` on every PHP file. | No syntax errors. | 0 files with syntax errors. | PASS |
| T26 | Schema and seed reproducibility | Build the database twice in memory from `schema.sql` and `seed.sql` and compare every row. Check row counts and `PRAGMA foreign_key_check` on `rewards.db`. | The two builds are identical. USER 5, ACCOUNT 5, GIFTCARD 20, REDEMPTION 0. No foreign key problems. HW3 ACCOUNT and GIFTCARD rows are unchanged. | IDENTICAL. Counts were 5 / 5 / 20 / 0. `foreign_key_check` returned no rows. The setup script verified all 25 HW3 ACCOUNT and GIFTCARD rows identical before migrating (tested on a copy of the HW4 baseline). | PASS |
| T20 | Password hash verification | Check the stored hashes for bsmith and pjones with `password_verify()`, using the correct password and a wrong one. Repeat for kito after T14. | Hashes start with `$2y$`. The correct password returns true and a wrong password returns false. | bsmith and pjones: `$2y$10$...`, correct=true, wrong=false. kito (after T14): correct=true, wrong=false. | PASS |
| T28 | Non-public files are blocked | With the server started as `php -S ... router.php`, request `/database/rewards.db`, `/database/seed.sql`, `/database/schema.sql`, `/database`, `/includes/db.php`, `/includes/header.php`, `/tests/query.php`, `/router.php`, `/.git/config`, `/tests/../database/rewards.db`, and `/%2e%2e/database/rewards.db`. Also request `/login.php`, `/css/styles.css`, and `/images/gift-card.png`. | Every private path returns 404. Public pages, CSS, and images still load. | All 11 private paths returned 404. `login.php`, `styles.css`, and `gift-card.png` returned 200. Before the fix, `rewards.db` downloaded with HTTP 200 (Defect D03). | PASS (after fix) |
| T12 | Unauthenticated page access | Without logging in, request `card-list.php`, `card-details.php?card_id=1`, `card-add.php`, `card-update.php?card_id=1`, `card-delete.php?card_id=1`, `cust-add.php`, `customer-profile.php`, `redeem.php`, `process-redemption.php`, `tests/validation-tests.php`, and `logout.php`, checking the response headers. Also send a made-up session cookie. | Each redirects to `login.php` and sends no `Set-Cookie` header, so no session is created. A made-up session ID is not kept. | All 11 returned 302 to `login.php` with no `Set-Cookie` header. `login.php` returned 200 with no cookie. A made-up ID was rejected by strict mode and the response deleted the cookie (`PHPSESSID=deleted`), so no session was kept. Before the fix, the redirect also set a new session cookie (Defect D02). | PASS (after fix) |
| T11 | Invalid login | Submit bsmith / wrongpass, nobody / mysecret, a blank username and password, `' OR '1'='1` as both fields, and BSMITH / mysecret. | Each returns to `login.php` with "Invalid username or password." and no session cookie. | All five redirected to `login.php?error=1` with no `Set-Cookie` header. The page showed "Invalid username or password." | PASS |
| T09 | Admin login | Log in as bsmith / mysecret. | Redirects to `card-list.php`. Navigation: Gift Card List, Add Gift Card, Add Customer, Redeem Gift Card, Logout, "Logged in as bsmith (Admin)". | Redirected to `card-list.php` with exactly that navigation. | PASS |
| T18 | Admin access to Admin functions | As bsmith, open `card-add.php`, `card-update.php?card_id=1`, `cust-add.php`, `redeem.php`, and `customer-profile.php`. | The Admin pages and `redeem.php` open. `customer-profile.php` (Customer only) shows Access Denied. | The Admin pages and `redeem.php` returned 200. `customer-profile.php` returned 403 Access Denied. | PASS |
| T25 | HW3 Gift Card CRUD regression | While logged in as bsmith, repeat T01–T08 (Part A steps). | The same results as in Part A. | T01: 12 of 12 PASS. T02: 20 cards. T03: correct details with Update, Delete, Redeem, and Return links. T04: card 21 added and redirected to the list. T05: form prepopulated ("Night Market Food Gift Card", Food & Beverage, 12.50, 1250); update saved and redirected to `card-details.php?card_id=21`. T06: GET showed the confirmation without deleting; POST deleted it; 20 cards remained. T07: each invalid input showed its message, and the script text was shown escaped; 20 cards remained. T08: "Invalid gift card ID." for abc and 0, "Gift card not found." for 9999, on all three pages. | PASS |
| T14 | Add Customer | As bsmith, add First Name Ken, Last Name Ito, Username kito, Password Ito2026pass. Query USER joined to ACCOUNT for kito. | The confirmation shows the user information without the password. The stored password is a `$2y$` hash, never plain text. A linked ACCOUNT exists. kito can log in. | The confirmation showed User ID 6, kito, Ken Ito, Customer, and Account ID 6 (Standard, 0 points). Hash `$2y$10$`, 60 characters. 0 rows store the plain-text password. kito logged in and reached `card-list.php`. | PASS |
| T19 | Duplicate username rejection | As bsmith, try to add customers named pjones, PJones, bsmith, and KITO. Then try inserting `KiTo` directly with SQL. | The form rejects all four with "That username is already in use." The database also rejects the case variant. | All four showed "That username is already in use. Choose a different username." USER and ACCOUNT stayed at 6 rows each. The direct SQL insert of `KiTo` failed with "UNIQUE constraint failed". Before the fix, the database accepted `BSMITH` (Defect D04). | PASS (after fix) |
| T17 | Logout and protected page access | As bsmith, click Logout, then open `card-list.php`. Repeat later as pjones with `customer-profile.php`. | Logout deletes the session cookie and returns to `login.php`. Protected pages then redirect to `login.php`. | Logout sent `PHPSESSID=deleted` and redirected to `login.php`. `card-list.php` and `customer-profile.php` then redirected to `login.php`. | PASS |
| T10 | Customer login | Log in as pjones / acrobat. | Redirects to `card-list.php`. Navigation: Gift Card List, Redeem Gift Card, My Profile, Logout, "Logged in as pjones (Customer)". | Redirected to `card-list.php` with exactly that navigation. | PASS |
| T13 | Customer attempts Admin page access | As pjones, type the URLs `card-add.php`, `card-update.php?card_id=1`, `card-delete.php?card_id=1`, and `cust-add.php`. Also POST to each. | Access Denied (HTTP 403) for GET and POST, with no database change. The Update and Delete links are hidden on the details page. | All returned 403 for GET and POST. GIFTCARD stayed at 20 and USER at 6. The details page showed only "Redeem this Gift Card". | PASS |
| T21 | Customer profile isolation | As pjones, open `customer-profile.php`, `?userId=3`, `?accountId=3`, and `?user_id=1`. Later, log in as mgarcia and open My Profile. | pjones always sees only pjones and 3,500 points. mgarcia sees only mgarcia and 48,000. | All four URLs showed pjones and 3,500. mgarcia's profile showed mgarcia and 48,000. | PASS |
| T15 | Successful redemption | pjones (3,500 points, no redemptions yet): Redeem Gift Card, select Coffee Shop Gift Card (1,000), click Confirm Redemption. Query REDEMPTION and ACCOUNT 2. | Success page with the card, $10.00, 1,000 points redeemed, and updated balance 2,500. REDEMPTION has 1 row (accountId 2, cardId 1, 1000). ACCOUNT 2 = 2,500. | Redemption ID 1, Coffee Shop Gift Card, $10.00, 1,000 redeemed, updated balance 2,500. REDEMPTION: `1 \| 2026-11-28 16:26:07 \| 2 \| 1 \| 1000`. ACCOUNT 2 = 2500. | PASS |
| T23 | Duplicate submission and CSRF | Immediately after T15, resubmit the same confirmation form (refresh the success page and confirm resubmission). Then submit with a tampered `csrf_token`. | Both are rejected with "This form has expired or was already submitted." (HTTP 403). Still 1 redemption and 2,500 points. | Resubmission: 403 "expired or was already submitted". Tampered token: 403. pjones = 2500, REDEMPTION count = 1. | PASS |
| T16 | Insufficient point redemption | Directly after T23, pjones (2,500 points) selects Hotel Stay Gift Card (10,000) and clicks Confirm Redemption. | "Redemption Unsuccessful" with a helpful message. No REDEMPTION row is added and the points stay at 2,500. | "Redemption Unsuccessful: Insufficient points. Hotel Stay Gift Card requires 10,000 points, but your account has 2,500 points." pjones = 2500, REDEMPTION count = 1. | PASS |
| T22 | Transaction rollback | Create the test trigger that makes the REDEMPTION insert fail. As mgarcia (48,000), redeem Department Store Gift Card (7,500). Check the points and the REDEMPTION count, then drop the trigger. | The points deduction runs first, the insert fails, and the transaction rolls back: "Redemption Unsuccessful", points still 48,000, REDEMPTION count still 1. | "The redemption could not be completed. No points were deducted." mgarcia = 48000, REDEMPTION count = 1. Trigger dropped (0 triggers left). | PASS |
| T24 | Gift card with redemption history | As bsmith, open `card-delete.php?card_id=1` (redeemed in T15) and force a POST. Try a direct SQL delete of card 1. | The page explains the card cannot be deleted and shows no Confirm Delete button. The card remains. The SQL delete is blocked by the foreign key. | "Coffee Shop Gift Card cannot be deleted because it has 1 redemption record(s)." Card 1 still existed after the forced POST. The SQL delete failed with "FOREIGN KEY constraint failed". | PASS |

## Defect log

| ID | Problem | Fix | Retest result |
|---|---|---|---|
| D01 (HW3) | Sending a form field as an array (for example, `cardName[]=x`) to `card-add.php` or `card-update.php` caused a PHP fatal error and an HTTP 500 response instead of a validation message. | Added `getPostValue()` to `includes/validation.php`, which returns "" for any value that is not plain text. The add and update pages read form values with it. | Array input now shows the matching validation message with HTTP 200 and saves nothing (see T07). |
| D02 (HW4) | **Found in ChatGPT's independent review and confirmed by Claude.** `requireLogin()` called `session_start()` before checking login, so an unauthenticated request to a protected page created a new session (the 302 response included `Set-Cookie: PHPSESSID=...`). HW4 requires a session to be created only after successful authentication. | `includes/auth.php`: protected pages call `resumeSession()`, which starts a session only when the browser already sent a session cookie. If the user is not logged in, `endSession()` destroys it and deletes the cookie before redirecting. `session.use_strict_mode` is on. Only `authenticate.php` creates a session (`startSession()`), after `password_verify()` succeeds. `logout.php` uses the same functions. | T12: all protected pages return 302 to `login.php` with no `Set-Cookie` header. A made-up session ID is not kept. Login, logout, and every role test still pass. |
| D03 (HW4) | **Found in ChatGPT's review and confirmed by Claude.** PHP's built-in server served private files directly: `/database/rewards.db` downloaded with HTTP 200 as a readable SQLite file, and `/database/seed.sql` (with the test passwords in comments) and `/includes/header.php` were also served. | Added `router.php` and start the server with `php -S 0.0.0.0:8000 router.php`. The router returns 404 for `database/`, `includes/`, `tests/query.php`, `router.php`, and hidden folders such as `.git`, after resolving `..` in the path. Every other request is served normally. | T28: all 11 private paths, including path-traversal forms, return 404. Pages, CSS, and images still load. The README run command was updated. |
| D04 (HW4) | **Found in ChatGPT's review and confirmed by Claude.** The form rejected duplicate usernames regardless of case, but the database `UNIQUE` rule was case-sensitive: a direct insert of `BSMITH` succeeded. | `schema.sql`: replaced the column-level `UNIQUE` with `CREATE UNIQUE INDEX USER_userName_unique ON USER (userName COLLATE NOCASE)`. `cust-add.php` checks with the same rule (`COLLATE NOCASE`). | T19: the form rejects pjones, PJones, bsmith, and KITO, and a direct SQL insert of `KiTo` fails with "UNIQUE constraint failed". |

## Part C – GitHub Codespaces confirmation run (to be completed by me)

Follow these steps in order. The expected values assume the database was reset in step C0 and that no other redemptions were made.

### Setup (terminal)

**C0.** Reset the database, then start the server with the router:

```
php -r '$db = new PDO("sqlite:database/rewards.db"); $db->exec(file_get_contents("database/schema.sql")); $db->exec(file_get_contents("database/seed.sql"));'
php -S 0.0.0.0:8000 router.php
```

Open a **second terminal** for the commands below, and open the forwarded port 8000 in the browser.

### Terminal checks

**T27 – PHP syntax.** Expected: no output.

```
find . -name "*.php" -not -path "./.git/*" -exec php -l {} \; | grep -v "No syntax errors"
```

**T26 – Reproducibility.** Expected: `IDENTICAL`, then counts 5 | 5 | 20 | 0, then `(no rows)`.

```
php -r 'function build(){ $d = new PDO("sqlite::memory:"); $d->exec(file_get_contents("database/schema.sql")); $d->exec(file_get_contents("database/seed.sql")); $o = ""; foreach (["USER","ACCOUNT","GIFTCARD","REDEMPTION"] as $t) { foreach ($d->query("SELECT * FROM $t", PDO::FETCH_NUM) as $r) { $o .= $t . json_encode($r) . "\n"; } } return $o; } echo build() === build() ? "IDENTICAL\n" : "DIFFERENT\n";'
php tests/query.php "SELECT (SELECT COUNT(*) FROM USER) AS users, (SELECT COUNT(*) FROM ACCOUNT) AS accounts, (SELECT COUNT(*) FROM GIFTCARD) AS giftcards, (SELECT COUNT(*) FROM REDEMPTION) AS redemptions"
php tests/query.php "PRAGMA foreign_key_check"
```

**T20 – Seed password hashes.** Expected: each line shows `$2y$10$... correct=true wrong=false`.

```
php -r '$d = new PDO("sqlite:database/rewards.db"); foreach (["bsmith" => "mysecret", "pjones" => "acrobat"] as $u => $p) { $h = $d->query("SELECT password FROM USER WHERE userName = \"$u\"")->fetchColumn(); echo "$u: ", substr($h, 0, 7), "... correct=", var_export(password_verify($p, $h), true), " wrong=", var_export(password_verify("wrong", $h), true), "\n"; }'
```

**T28 – Private files blocked.** Expected: `404` for each.

```
for p in database/rewards.db database/seed.sql includes/db.php tests/query.php .git/config; do curl -s -o /dev/null -w "$p %{http_code}\n" "http://localhost:8000/$p"; done
```

**T12 – Unauthenticated access.** Expected: each shows `302` and `Location: login.php`, and **no** `Set-Cookie` line.

```
for p in card-list.php card-add.php cust-add.php customer-profile.php redeem.php process-redemption.php; do echo "== $p"; curl -s -D - -o /dev/null "http://localhost:8000/$p" | grep -i -E "^(HTTP|Location|Set-Cookie)"; done
```

### Browser checks (in this order)

1. **T11:** on the Login page, try bsmith / wrongpass, then nobody / mysecret. Expected: "Invalid username or password." both times.
2. **T09:** log in as **bsmith / mysecret**. Expected: Gift Card List page; navigation shows Gift Card List, Add Gift Card, Add Customer, Redeem Gift Card, Logout, and "Logged in as bsmith (Admin)".
3. **T18:** click Add Gift Card, Add Customer, and Redeem Gift Card; each page opens. Change the URL to `/customer-profile.php`. Expected: Access Denied.
4. **T01–T08 (T25):** repeat the Part A steps while logged in as bsmith. Notes:
   - T01: open `/tests/validation-tests.php`; expected 12 of 12 tests passed.
   - T04–T06: the new card is Card ID 21. It is deleted again in T06.
   - T07: use browser developer tools to remove `required`/`min` or edit an option value before submitting.
5. **T14:** Add Customer with Ken / Ito / **kito** / **Ito2026pass**. Expected: "Customer created", User ID 6, Account ID 6 (Standard, 0 points), and no password shown. In the terminal, expected: `kito | Customer | $2y$10$ | 60 | 6 | Standard | 0`, then `correct=true wrong=false`.

   ```
   php tests/query.php "SELECT userName, role, substr(password, 1, 7) AS hashStart, length(password) AS hashLength, accountId, accountType, points FROM USER JOIN ACCOUNT ON ACCOUNT.userId = USER.userId WHERE userName = 'kito'"
   php -r '$d = new PDO("sqlite:database/rewards.db"); $h = $d->query("SELECT password FROM USER WHERE userName = \"kito\"")->fetchColumn(); echo "correct=", var_export(password_verify("Ito2026pass", $h), true), " wrong=", var_export(password_verify("wrong", $h), true), "\n";'
   ```
6. **T19:** Add Customer with usernames **pjones**, then **PJones**, then **KITO** (any names, password Password123). Expected: "That username is already in use." each time.
7. **T17 (Admin):** click Logout. Expected: Login page. Change the URL to `/card-list.php`. Expected: back to Login.
8. **T10:** log in as **pjones / acrobat**. Expected: navigation shows Gift Card List, Redeem Gift Card, My Profile, Logout, and "Logged in as pjones (Customer)".
9. **T13:** change the URL to `/card-add.php`, then `/cust-add.php`, then `/card-delete.php?card_id=1`. Expected: Access Denied each time. Card details show no Update or Delete links.
10. **T21:** click My Profile. Expected: pjones, Available Points **3,500**. Change the URL to `/customer-profile.php?userId=3`. Expected: still pjones and 3,500.
11. **T15:** Redeem Gift Card → **Select** Coffee Shop Gift Card → Confirm Redemption. Expected: Redemption Successful, 1,000 points redeemed, **Updated Point Balance: 2,500**. In the terminal, expected: one row (accountId 2, cardId 1, 1000), then `2500`.

    ```
    php tests/query.php "SELECT * FROM REDEMPTION"
    php tests/query.php "SELECT points FROM ACCOUNT WHERE accountId = 2"
    ```
12. **T23:** on the success page, press **Refresh** and confirm resubmitting the form. Expected: "This form has expired or was already submitted." Rerun the two queries from step 11. Expected: still 1 row and 2500.
13. **T16:** Redeem Gift Card → Select **Hotel Stay Gift Card** (10,000) → Confirm Redemption. Expected: "Redemption Unsuccessful … requires 10,000 points, but your account has 2,500 points." Rerun the queries. Expected: still 1 row and 2500.
14. **T17 (Customer):** Logout, then change the URL to `/customer-profile.php`. Expected: Login page.
15. **T21 (second customer):** log in as **mgarcia / Garcia2026!** → My Profile. Expected: mgarcia, **48,000**.
16. **T22:** create the test trigger in the terminal:

    ```
    php tests/query.php "CREATE TRIGGER test_fail_redemption BEFORE INSERT ON REDEMPTION BEGIN SELECT RAISE(ABORT, 'Simulated failure'); END"
    ```

    In the browser, redeem **Department Store Gift Card** (7,500). Expected: "The redemption could not be completed. No points were deducted." Then run:

    ```
    php tests/query.php "SELECT points FROM ACCOUNT WHERE accountId = 3"
    php tests/query.php "SELECT COUNT(*) AS redemptions FROM REDEMPTION"
    php tests/query.php "DROP TRIGGER test_fail_redemption"
    ```

    Expected: `48000`, then `1`.
17. **T24:** Logout, log in as bsmith, and open `/card-delete.php?card_id=1`. Expected: "Coffee Shop Gift Card cannot be deleted because it has 1 redemption record(s)." with no Confirm Delete button.

### Finish (terminal)

**C1.** Stop the server (Ctrl+C), reset the database to the clean seed data so `rewards.db` is committed in its original state, and confirm the counts. Expected: 5 | 5 | 20 | 0.

```
php -r '$db = new PDO("sqlite:database/rewards.db"); $db->exec(file_get_contents("database/schema.sql")); $db->exec(file_get_contents("database/seed.sql"));'
php tests/query.php "SELECT (SELECT COUNT(*) FROM USER) AS users, (SELECT COUNT(*) FROM ACCOUNT) AS accounts, (SELECT COUNT(*) FROM GIFTCARD) AS giftcards, (SELECT COUNT(*) FROM REDEMPTION) AS redemptions"
```

### Part C results

Date: November 28, 2026

Environment: GitHub Codespaces, PHP 8.4.27, SQLite.

| Test ID | Test | Result | Notes |
|---|---|---|---|
| T01 | Validation test harness | PASS | 12 of 12 tests passed. |
| T02 | View Gift Card List | PASS | All 20 seeded gift cards displayed. |
| T03 | View Gift Card Details | PASS | Coffee Shop Gift Card displayed correctly. |
| T04 | Add Gift Card | PASS | Night Market Food Gift Card successfully created. |
| T05 | Update Gift Card | PASS | Existing values prepopulated and updated values saved. |
| T06 | Delete Gift Card | PASS | Test gift card successfully deleted. |
| T07 | Invalid or altered input handling | PARTIAL | Browser validation confirmed. Full server-side edge cases tested by Claude in Parts A and B. |
| T08 | Invalid Gift Card identifier handling | PASS | Representative invalid and nonexistent IDs handled correctly on the details page. |
| T09 | Admin login | PASS | Successfully logged in as bsmith after retrying. |
| T10 | Customer login | PASS | Successfully logged in as pjones. Customer navigation displayed correctly. |
| T11 | Invalid login | PASS | Invalid credentials rejected. |
| T12 | Unauthenticated page access | PASS | All six tested endpoints returned HTTP 302 to login.php without creating session cookies. |
| T13 | Customer attempts Admin page access | PASS | Tested Admin pages denied customer access. |
| T14 | Add Customer | PASS | kito created with linked Standard account, Account ID 6, and zero points. |
| T15 | Successful redemption | PASS | Redemption ID 1 created for Account 2 and Card 1. Balance decreased from 3500 to 2500. |
| T16 | Insufficient point redemption | PASS | Database retained one redemption and balance of 2500. |
| T17 | Logout and protected page access | PASS | Logout and protected-page redirects verified. |
| T18 | Admin access to Admin functions | PASS | Admin functions accessible; customer profile access denied. |
| T19 | Duplicate username rejection | PASS | Tested duplicate usernames rejected. |
| T20 | Password hash verification | PASS | Seed passwords verified. New customer hash used bcrypt with cost 12 and length 60. Correct passwords accepted and incorrect passwords rejected. |
| T21 | Customer profile isolation | PASS | Customer profile isolation and second customer profile checked. |
| T22 | Transaction rollback | PASS | Simulated insertion failure left account balance at 48000 and redemption count at 1. Test trigger removed. |
| T23 | Duplicate submission and CSRF | PASS | Repeated submission did not create another redemption or deduct additional points. |
| T24 | Gift card with redemption history | PASS | Deletion of redeemed Coffee Shop Gift Card blocked. |
| T25 | HW3 Gift Card CRUD regression | PARTIAL | Core CRUD functionality passed. Exhaustive invalid-input regression cases were not independently repeated. |
| T26 | Schema and seed reproducibility | PASS | IDENTICAL builds; counts 5/5/20/0; no foreign key violations. |
| T27 | PHP syntax validation | PASS | No PHP syntax errors. |
| T28 | Non-public files are blocked | PASS | All five tested private paths returned HTTP 404. |

### Confirmation run notes

- Intermittent browser login failures occurred during testing.
  Direct POST requests confirmed that the authentication handler
  accepted valid credentials. Manually typing credentials instead
  of copying and pasting resolved the final login issue.
  The exact cause was not established.
- PHP 8.4 generated new bcrypt password hashes with a cost of 12
  rather than the cost of 10 used in the seed data.
  Password verification passed.
- Xdebug connection warnings did not prevent application operation.
- Part C confirms the specific checks performed in Codespaces.
  Exhaustive development and edge-case testing is documented
  separately in Parts A and B.
- After testing, the server was stopped and the database was reset.
  Final counts: USER 5, ACCOUNT 5, GIFTCARD 20, REDEMPTION 0.