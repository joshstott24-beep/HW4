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

// A gift card that has been redeemed is linked to REDEMPTION records (foreign key).
// It is not deleted, so the redemption history stays complete.
$redemptionCount = 0;
if ($card) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM REDEMPTION WHERE cardId = :cardId");
    $stmt->execute(["cardId" => $cardId]);
    $redemptionCount = (int) $stmt->fetchColumn();
}

// Delete only after the user confirms through the POST form.
if ($card && $redemptionCount === 0 && $_SERVER["REQUEST_METHOD"] === "POST") {
    requireValidCsrfToken();
    $stmt = $pdo->prepare("DELETE FROM GIFTCARD WHERE cardId = :cardId");
    $stmt->execute(["cardId" => $cardId]);

    header("Location: card-list.php");
    exit;
}

$pageTitle = "Delete Gift Card";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/nav.php";
?>
  <main class="page narrow">
    <h1>Delete Gift Card</h1>

    <?php if ($cardId === false) { ?>
      <p class="error">Invalid gift card ID.</p>
      <p><a href="card-list.php">Return to Gift Card List</a></p>
    <?php } elseif (!$card) { ?>
      <p class="error">Gift card not found.</p>
      <p><a href="card-list.php">Return to Gift Card List</a></p>
    <?php } elseif ($redemptionCount > 0) { ?>
      <p class="error">
        <?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?> cannot be deleted because it has
        <?= $redemptionCount ?> redemption record(s). Redemption history must be kept.
      </p>
      <p><a href="card-details.php?card_id=<?= $cardId ?>">Return to Gift Card Details</a></p>
    <?php } else { ?>
      <p>Are you sure you want to delete this gift card?</p>

      <img src="images/gift-card.png" alt="<?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?>" class="details-image">

      <p><strong>Card ID:</strong> <?= $card["cardId"] ?></p>
      <p><strong>Card Name:</strong> <?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Card Type:</strong> <?= htmlspecialchars($card["cardType"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Card Value:</strong> $<?= number_format($card["cardValue"], 2) ?></p>
      <p><strong>Points Required:</strong> <?= number_format($card["points"]) ?></p>

      <form action="card-delete.php?card_id=<?= $cardId ?>" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">
        <div class="actions">
          <button type="submit">Confirm Delete</button>
          <a href="card-details.php?card_id=<?= $cardId ?>" class="cancel">Cancel</a>
        </div>
      </form>
    <?php } ?>
  </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
