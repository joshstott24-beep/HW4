<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/validation.php";

$cardId = validateCardId($_GET["card_id"] ?? "");
$card = false;
if ($cardId !== false) {
    $card = getGiftCard($pdo, $cardId);
}

// Delete only after the user confirms through the POST form.
if ($card && $_SERVER["REQUEST_METHOD"] === "POST") {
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
    <?php } else { ?>
      <p>Are you sure you want to delete this gift card?</p>

      <img src="images/gift-card.png" alt="<?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?>" class="details-image">

      <p><strong>Card ID:</strong> <?= $card["cardId"] ?></p>
      <p><strong>Card Name:</strong> <?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Card Type:</strong> <?= htmlspecialchars($card["cardType"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Card Value:</strong> $<?= number_format($card["cardValue"], 2) ?></p>
      <p><strong>Points Required:</strong> <?= number_format($card["points"]) ?></p>

      <form action="card-delete.php?card_id=<?= $cardId ?>" method="post">
        <div class="actions">
          <button type="submit">Confirm Delete</button>
          <a href="card-details.php?card_id=<?= $cardId ?>" class="cancel">Cancel</a>
        </div>
      </form>
    <?php } ?>
  </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
