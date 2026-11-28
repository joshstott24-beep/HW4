# Test Report – HW3 Gift Card Management

**Environment:** PHP built-in server (`php -S`), SQLite database `database/rewards.db` built from `schema.sql` and `seed.sql` (5 ACCOUNT, 20 GIFTCARD records). On a freshly built database, the card added in T04 receives Card ID 21.

This report has two parts:

- **Part A – Development test run:** performed by Claude (AI assistant) on November 15, 2026, running this same code on a local PHP built-in server. The results below are from that run.
- **Part B – GitHub Codespaces confirmation run:** performed by me in GitHub Codespaces by repeating the Part A steps.

## Part A – Development test run (Claude, November 15, 2026)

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

### Defect log

| ID | Problem | Fix | Retest result |
|---|---|---|---|
| D01 | Sending a form field as an array (for example, `cardName[]=x`) to `card-add.php` or `card-update.php` caused a PHP fatal error (`trim()` received an array) and an HTTP 500 response instead of a validation message. | Added `getPostValue()` to `includes/validation.php`. It returns a trimmed string, or an empty string when the value is missing or is not plain text. `card-add.php` and `card-update.php` now read form values with this function. | Array input for each field now shows the matching validation message with HTTP 200, and nothing is saved. A valid add still succeeds, and the validation harness still shows 8 of 8 PASS. |

## Part B – GitHub Codespaces confirmation run

Date: ____________

Repeat the steps for each test in Part A and record the result.

| Test ID | Test | Result (PASS / FAIL) | Notes |
|---|---|---|---|
| T01 | Validation test harness | | |
| T02 | View Gift Card List | | |
| T03 | View Gift Card Details | | |
| T04 | Add Gift Card | | |
| T05 | Update Gift Card | | |
| T06 | Delete Gift Card | | |
| T07 | Invalid or altered input handling | | |
| T08 | Invalid Gift Card identifier handling | | |
