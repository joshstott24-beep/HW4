<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/validation.php";
require_once __DIR__ . "/includes/authorization.php";

// Admin only.
requireRole([ROLE_ADMIN]);

$cardId = validateCardId($_GET["card_id"] ?? "");
$card = false;
if ($cardId !== false) {
    $card = getGiftCard($pdo, $cardId);
}

$errors = [];

if ($card) {
    // Start with the values currently stored in the database.
    $cardName = $card["cardName"];
    $cardType = $card["cardType"];
    $cardValue = number_format($card["cardValue"], 2, ".", "");
    $points = (string) $card["points"];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        requireValidCsrfToken();
        $cardName = getPostValue("cardName");
        $cardType = getPostValue("cardType");
        $cardValue = getPostValue("cardValue");
        $points = getPostValue("points");

        $errors = validateGiftCard($cardName, $cardType, $cardValue, $points);

        if (count($errors) === 0) {
            $stmt = $pdo->prepare(
                "UPDATE GIFTCARD
                 SET cardName = :cardName, cardType = :cardType, cardValue = :cardValue, points = :points
                 WHERE cardId = :cardId"
            );
            $stmt->execute([
                "cardName" => $cardName,
                "cardType" => $cardType,
                "cardValue" => (float) $cardValue,
                "points" => (int) $points,
                "cardId" => $cardId
            ]);

            header("Location: card-details.php?card_id=" . $cardId);
            exit;
        }
    }
}

$pageTitle = "Update Gift Card";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/nav.php";
?>
  <main class="page narrow">
    <h1>Update Gift Card</h1>

    <?php if ($cardId === false) { ?>
      <p class="error">Invalid gift card ID.</p>
      <p><a href="card-list.php">Return to Gift Card List</a></p>
    <?php } elseif (!$card) { ?>
      <p class="error">Gift card not found.</p>
      <p><a href="card-list.php">Return to Gift Card List</a></p>
    <?php } else { ?>

      <?php if (count($errors) > 0) { ?>
        <ul class="errors">
          <?php foreach ($errors as $error) { ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li>
          <?php } ?>
        </ul>
      <?php } ?>

      <form action="card-update.php?card_id=<?= $cardId ?>" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">
        <label for="cardName">Card Name</label>
        <input type="text" id="cardName" name="cardName" maxlength="100" value="<?= htmlspecialchars($cardName, ENT_QUOTES, "UTF-8") ?>" required>

        <label for="cardType">Card Type</label>
        <select id="cardType" name="cardType" required>
          <option value="">Select a card type</option>
          <?php foreach (CARD_TYPES as $type) { ?>
            <option value="<?= htmlspecialchars($type, ENT_QUOTES, "UTF-8") ?>" <?php if ($type === $cardType) { echo "selected"; } ?>><?= htmlspecialchars($type, ENT_QUOTES, "UTF-8") ?></option>
          <?php } ?>
        </select>

        <label for="cardValue">Card Value</label>
        <input type="number" id="cardValue" name="cardValue" min="0.01" step="0.01" value="<?= htmlspecialchars($cardValue, ENT_QUOTES, "UTF-8") ?>" required>

        <label for="points">Points Required</label>
        <input type="number" id="points" name="points" min="1" step="1" value="<?= htmlspecialchars($points, ENT_QUOTES, "UTF-8") ?>" required>

        <div class="actions">
          <button type="submit">Submit</button>
          <a href="card-details.php?card_id=<?= $cardId ?>" class="cancel">Cancel</a>
        </div>
      </form>
    <?php } ?>
  </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
