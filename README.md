# HW2
## HW3 – Gift Card Management

A PHP application that manages AirAsia Rewards gift cards using SQLite and PDO. It builds on the HW1 wireframes and the HW2 HTML/CSS prototype.

### How to run (GitHub Codespaces)

1. Start the PHP built-in server from the repository root:

   ```
   php -S 0.0.0.0:8000
   ```

2. Open the forwarded port 8000 and go to `/card-list.php`.
3. Validation tests: `/tests/validation-tests.php`.

### Database

`database/rewards.db` is created from `database/schema.sql` and `database/seed.sql` (5 ACCOUNT records, 20 GIFTCARD records).

To **reset** the database to the original seed data (this erases all added, changed, or deleted gift cards), run:

```
php -r '$db = new PDO("sqlite:database/rewards.db"); $db->exec(file_get_contents("database/schema.sql")); $db->exec(file_get_contents("database/seed.sql"));'
```

### Project structure

| Folder / file | Purpose |
|---|---|
| `card-list.php`, `card-details.php`, `card-add.php`, `card-update.php`, `card-delete.php` | Gift Card pages (CRUD) |
| `includes/header.php`, `nav.php`, `footer.php` | Shared page templates (loaded with `require_once`) |
| `includes/db.php` | Shared PDO connection to SQLite |
| `includes/validation.php` | Reusable server-side validation functions |
| `database/schema.sql`, `seed.sql`, `rewards.db` | Database scripts and SQLite database |
| `tests/validation-tests.php` | Validation test harness (no database changes) |
| `test-report.md` | Application test report |
| `ai-use.txt` | AI use disclosure |

### Use Case Traceability

| Use case | PHP page or pages | Database table | Test evidence |
|---|---|---|---|
| View a List of Gift Cards | `card-list.php` | GIFTCARD | Test T02: opened card-list.php and confirmed all 20 seeded gift cards appear with image, card name, and points, each linking to card-details.php. |
| View Details of One Gift Card | `card-details.php` | GIFTCARD | Test T03: opened card-details.php?card_id=1 and confirmed the displayed attributes match the GIFTCARD record. |
| Add a Gift Card | `card-add.php` | GIFTCARD | Test T04: submitted valid Gift Card data and confirmed the new record appeared on card-list.php and in the GIFTCARD table. |
| Update a Gift Card | `card-update.php` | GIFTCARD | Test T05: changed the values on the prepopulated form and confirmed card-details.php and the GIFTCARD record showed the updated values. |
| Delete a Gift Card | `card-delete.php` | GIFTCARD | Test T06: confirmed deletion on the POST confirmation page and verified the record was removed from card-list.php and the GIFTCARD table. |

### Design notes

- Table names, column names, and attributes follow the AirAsia Requirements Document (ACCOUNT, GIFTCARD).
- The requirements document does not list Card Type values, so the application uses a fixed list for the dropdown and server validation: Food & Beverage, Retail, Entertainment, Travel, Electronics.
- `ACCOUNT.userId` will reference the USER table, which is added in HW4 with login and redemption.
- Following the HW3 workflow, a successful update returns to the card's details page, and deletion requires a POST confirmation page.
