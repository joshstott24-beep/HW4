# AirAsia Rewards Redemption System

A PHP application (PDO + SQLite) that lets AirAsia Rewards members redeem reward points for gift cards. It was built across four assignments:

- **HW1:** wireframes
- **HW2:** static HTML/CSS prototype
- **HW3:** Gift Card management with SQLite, PDO, shared templates, and server-side validation
- **HW4:** secure login, sessions, role-based authorization, customer creation, customer profile, and gift card redemption

## How to run (GitHub Codespaces)

1. Start the PHP built-in server from the repository root **with the router**:

   ```
   php -S 0.0.0.0:8000 router.php
   ```

   `router.php` blocks web access to private files (`database/`, `includes/`, `tests/query.php`, hidden folders such as `.git`). The built-in server ignores `.htaccess`, so always start it with `router.php`.

2. Open the forwarded port 8000 and go to `/login.php`.
3. Validation tests (after logging in): `/tests/validation-tests.php`.
4. Check database records from the terminal: `php tests/query.php "SELECT * FROM USER"`.

## Test accounts

| Role | Username | Password |
|---|---|---|
| Admin | bsmith | mysecret |
| Customer | pjones | acrobat |
| Customer | mgarcia | Garcia2026! |
| Customer | tnguyen | Nguyen2026! |
| Customer | alee | Lee2026! |

Passwords are stored only as `password_hash()` (bcrypt) hashes.

## Database

`database/rewards.db` is built from `database/schema.sql` and `database/seed.sql`:

- **USER:** 5 records
- **ACCOUNT:** 5 records (unchanged from HW3)
- **GIFTCARD:** 20 records (unchanged from HW3)
- **REDEMPTION:** empty until gift cards are redeemed

Relationships follow the Requirements Document ERD:

- USER 1 --< ACCOUNT (`userId`)
- ACCOUNT 1 --< REDEMPTION (`accountId`)
- GIFTCARD 1 --< REDEMPTION (`cardId`)

Foreign keys are enforced with `PRAGMA foreign_keys = ON` in `includes/db.php`.

To **reset** the database to the original seed data (this erases all changes and redemptions), run:

```
php -r '$db = new PDO("sqlite:database/rewards.db"); $db->exec(file_get_contents("database/schema.sql")); $db->exec(file_get_contents("database/seed.sql"));'
```

## Project structure

| Folder / file | Purpose |
|---|---|
| `login.php`, `authenticate.php`, `logout.php` | Login form, login processing, logout |
| `card-list.php`, `card-details.php`, `card-add.php`, `card-update.php`, `card-delete.php` | Gift Card pages (CRUD) |
| `cust-add.php` | Add a customer (Admin only) |
| `customer-profile.php` | Logged-in customer's profile, points, and redemption history (Customer only) |
| `redeem.php`, `process-redemption.php` | Choose and confirm a gift card; process the redemption transaction |
| `includes/header.php`, `nav.php`, `footer.php` | Shared page templates (navigation changes by role) |
| `includes/db.php` | Shared PDO connection and lookup functions |
| `includes/auth.php` | Sessions, `requireLogin()`, CSRF tokens |
| `includes/authorization.php` | Roles, `hasRole()`, `requireRole()` |
| `includes/validation.php` | Server-side validation functions |
| `database/schema.sql`, `seed.sql`, `rewards.db` | Database scripts and SQLite database |
| `tests/validation-tests.php` | Validation test harness (no database changes) |
| `tests/query.php` | Command-line database query helper for testing (does not run in the browser) |
| `router.php` | Router for PHP's built-in server; blocks web access to private files |
| `test-report.md` | Test report |
| `ai-use.txt` | AI use disclosure |

## Permissions (enforced on the server)

| Function | Admin | Customer | Page check |
|---|---|---|---|
| View Gift Card List and Details | Yes | Yes | `requireLogin()` |
| Add, Update, Delete Gift Cards | Yes | No | `requireRole([ROLE_ADMIN])` |
| Add Customers | Yes | No | `requireRole([ROLE_ADMIN])` |
| View own profile and points | No | Yes | `requireRole([ROLE_CUSTOMER])` |
| Redeem Gift Cards | Yes | Yes | `requireRole(REDEEM_ROLES)` |

Every page except `login.php` and `authenticate.php` requires login. A logged-in user without the required role gets an "Access Denied" page (HTTP 403), even if they type the URL directly.

## Use Case Traceability

Use case names are taken from the AirAsia Requirements Document. Two HW4 use cases that the Requirements Document does not list are named as in the HW4 assignment and marked *(HW4)*.

| Requirements document use case | PHP page or pages | Database table or tables | Test evidence |
|---|---|---|---|
| 1. Login | `login.php`, `authenticate.php` | USER | T09–T12: bsmith/mysecret and pjones/acrobat log in and reach card-list.php; wrong passwords and unknown usernames show the same general error; protected pages redirect to login.php without creating a session. |
| Log out of the system *(HW4)* | `logout.php` | Session only | T17: after Logout the user returns to login.php, and reopening a protected page redirects to login.php. |
| 2. View a list of gift cards | `card-list.php` | GIFTCARD | T02: card-list.php shows all 20 cards with image, card name, and points, each linking to card-details.php. |
| 3. View details of one gift card | `card-details.php` | GIFTCARD | T03: card-details.php?card_id=1 shows the card's attributes and image, with Update/Delete links for Admin only. |
| 4. Add data for a new gift card | `card-add.php` | GIFTCARD | T04: an Admin submitted valid data and the new card appeared on card-list.php and in GIFTCARD. |
| 5. Update data for one gift card | `card-update.php` | GIFTCARD | T05: an Admin changed the prepopulated values and card-details.php and GIFTCARD showed the update. |
| 6. Delete a card | `card-delete.php` | GIFTCARD, REDEMPTION | T06, T24: a card with no redemptions is deleted after POST confirmation; a redeemed card is kept. |
| 7. Add a customer | `cust-add.php` | USER, ACCOUNT | T14, T19, T20: an Admin created a customer whose password is stored as a verifiable hash, with a linked ACCOUNT; duplicate usernames are rejected. |
| View customer profile and points *(HW4)* | `customer-profile.php` | USER, ACCOUNT, REDEMPTION, GIFTCARD | T21: each customer sees only their own account and points, even when URL parameters are added. |
| 8. Redeem gift cards | `redeem.php`, `process-redemption.php` | ACCOUNT, GIFTCARD, REDEMPTION | T15, T16, T22: a successful redemption inserts a REDEMPTION record and reduces points; insufficient points and a forced failure leave the database unchanged. |

## Design decisions

These are the points where the Requirements Document is silent or conflicts with the HW4 assignment, and how each was resolved.

- **Redemption roles:** use case 8 in the Requirements Document lists both Customer and Admin. The HW4 assignment says the Requirements Document takes priority when it specifies a permission, so both roles may redeem. This is set by one constant, `REDEEM_ROLES`, in `includes/authorization.php`.
- **Customer profile:** this page is not in the Requirements Document. Following the HW4 permission table, it is Customer only.
- **Login redirect:** after login, both roles go to card-list.php (Requirements Document use case 1).
- **Role values:** `Admin` and `Customer`, matching the HW4 assignment.
- **Usernames:** HW4 requires duplicate usernames to be rejected. `cust-add.php` checks `userName = :userName COLLATE NOCASE`, and the database enforces the same rule with a unique index, `USER (userName COLLATE NOCASE)`, so "bsmith" and "BSmith" cannot both exist. The `userName` column definition itself is unchanged from the Requirements Document. Login compares usernames exactly as stored.
- **New customers:** cust-add.php creates the USER and a linked ACCOUNT (`Standard`, 0 points) in one transaction, because the profile and redemption pages need an ACCOUNT. The confirmation shows the new user's information (Requirements Document use case 7). The password is never shown or stored as plain text.
- **Password rules:** usernames are 3–50 letters or numbers. Passwords are 8–72 characters; bcrypt uses at most 72 bytes.
- **One account per user:** the ERD allows several accounts per user, but each user in this application has one. Pages use the user's first ACCOUNT, always looked up from the session's userId.
- **Redemption date:** stored as text `YYYY-MM-DD HH:MM:SS` (America/Denver time), since the `date` column is varchar(100).
- **Redeemed gift cards:** a gift card with REDEMPTION records cannot be deleted. The page explains why, and the foreign key also blocks it, so redemption history is never lost.
- **HW3 workflow choices kept:** after an update the app returns to the card's details page, and deletion requires a POST confirmation page. Card Type values are Food & Beverage, Retail, Entertainment, Travel, and Electronics.

## Security summary

- **Passwords:** `password_hash()` when created, `password_verify()` at login.
- **Prepared statements:** every query that uses form, URL, or session values.
- **Sessions:**
  - A session is created only in `authenticate.php`, after a successful login.
  - Protected pages only resume a session the browser already has (`resumeSession()`). An unauthenticated or unknown session is discarded rather than kept (`endSession()`).
  - `session.use_strict_mode` is on, so PHP rejects session IDs it did not create.
  - `session_regenerate_id(true)` runs after login.
  - The session stores only `userId`, `userName`, and `role`.
  - The cookie is HttpOnly and SameSite=Lax.
  - Logout clears the session values, expires the cookie, and destroys the session.
- **Authorization:** `requireLogin()` and `requireRole()` run at the top of every protected page, before any output or database change.
- **CSRF:** every state-changing form used after login (add, update, and delete gift card; add customer; redeem) includes a session token that is checked with `hash_equals()`. The token is replaced after a successful redemption or customer creation, so a refresh or double-click cannot submit twice.
- **Known limitation – login form CSRF:** the login form has no CSRF token.
  - **Why:** HW4 requires that a session be created only after successful authentication, and a standard CSRF token needs a session to be stored in.
  - **What SameSite does not do:** `SameSite=Lax` does **not** protect the login form. It only controls when the browser sends an existing session cookie, and a visitor who is not logged in has none.
  - **Remaining risk ("login CSRF"):** another website could submit the login form with an attacker's own username and password, so the victim's browser is logged in to the attacker's account. It does not reveal the victim's password or data, but the victim could act inside the wrong account without noticing.
  - **What would fix it:** a pre-login token, such as a double-submit cookie or a check of the request's `Origin` header. That is outside the HW4 scope.
- **Private files:** `router.php` returns 404 for `database/` (including `rewards.db` and the SQL scripts), `includes/`, `tests/query.php`, `router.php`, and hidden folders such as `.git`.
- **Redemption transaction:**
  1. The points deduction (`UPDATE ... WHERE points >= cost`, so the balance can never go negative) and the REDEMPTION insert run inside `beginTransaction()` / `commit()`.
  2. Any failure calls `rollBack()`.
- **Output:** `htmlspecialchars()` on every displayed value.
