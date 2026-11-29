<?php
// Validation test harness. Tests the functions in includes/validation.php only.
// It does not connect to the database, so no records are added, changed, or deleted.
require_once __DIR__ . "/../includes/validation.php";
require_once __DIR__ . "/../includes/auth.php";

// Protected like every other page: log in first.
requireLogin("../login.php");

// Each test: name, input description, expected result, actual result.
// true means "passes validation", false means "fails validation".
$tests = [
    ["Valid Gift Card data", "Coffee Shop Gift Card, Food & Beverage, 10.00, 1000", true,
        count(validateGiftCard("Coffee Shop Gift Card", "Food & Beverage", "10.00", "1000")) === 0],
    ["Blank Card Name", "Card Name is blank", false,
        count(validateGiftCard("", "Food & Beverage", "10.00", "1000")) === 0],
    ["Altered or invalid Card Type", "Card Type = Free Flights", false,
        count(validateGiftCard("Coffee Shop Gift Card", "Free Flights", "10.00", "1000")) === 0],
    ["Zero Card Value", "Card Value = 0", false,
        count(validateGiftCard("Coffee Shop Gift Card", "Food & Beverage", "0", "1000")) === 0],
    ["Negative Card Value", "Card Value = -5", false,
        count(validateGiftCard("Coffee Shop Gift Card", "Food & Beverage", "-5", "1000")) === 0],
    ["Invalid Points Required", "Points Required = 12.5", false,
        count(validateGiftCard("Coffee Shop Gift Card", "Food & Beverage", "10.00", "12.5")) === 0],
    ["Valid Gift Card ID", "card_id = 12", true,
        validateCardId("12") !== false],
    ["Invalid Gift Card ID", "card_id = abc", false,
        validateCardId("abc") !== false],
    ["Valid customer data (HW4)", "Maria, Garcia, mgarcia2, Garcia2026!", true,
        count(validateCustomer("Maria", "Garcia", "mgarcia2", "Garcia2026!")) === 0],
    ["Blank First Name (HW4)", "First Name is blank", false,
        count(validateCustomer("", "Garcia", "mgarcia2", "Garcia2026!")) === 0],
    ["Invalid username (HW4)", "Username = m garcia!", false,
        count(validateCustomer("Maria", "Garcia", "m garcia!", "Garcia2026!")) === 0],
    ["Short password (HW4)", "Password = abc", false,
        count(validateCustomer("Maria", "Garcia", "mgarcia2", "abc")) === 0],
];

$passedCount = 0;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Validation Tests - AirAsia Rewards</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
  <main class="page">
    <h1>Validation Tests</h1>

    <table>
      <tr>
        <th>Test</th>
        <th>Input</th>
        <th>Expected</th>
        <th>Actual</th>
        <th>Result</th>
      </tr>
      <?php foreach ($tests as $test) {
          $passed = ($test[2] === $test[3]);
          if ($passed) {
              $passedCount++;
          }
      ?>
        <tr>
          <td><?= htmlspecialchars($test[0], ENT_QUOTES, "UTF-8") ?></td>
          <td><?= htmlspecialchars($test[1], ENT_QUOTES, "UTF-8") ?></td>
          <td><?= $test[2] ? "Passes validation" : "Fails validation" ?></td>
          <td><?= $test[3] ? "Passes validation" : "Fails validation" ?></td>
          <td class="<?= $passed ? "pass" : "fail" ?>"><?= $passed ? "PASS" : "FAIL" ?></td>
        </tr>
      <?php } ?>
    </table>

    <p><strong><?= $passedCount ?> of <?= count($tests) ?> tests passed.</strong></p>
  </main>
</body>
</html>
