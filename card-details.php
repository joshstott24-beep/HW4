<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/validation.php";
require_once __DIR__ . "/includes/authorization.php";

// Admin and Customer may view details.
requireLogin();

$cardId = validateCardId($_GET["card_id"] ?? "");
$card = false;
if ($cardId !== false) {
    $card = getGiftCard($pdo, $cardId);
}

$pageTitle = "Gift Card Details";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/nav.php";
?>
  <main class="page">
    <h1>Gift Card Details</h1>

    <?php if ($cardId === false) { ?>
      <p class="error">Invalid gift card ID.</p>
    <?php } elseif (!$card) { ?>
      <p class="error">Gift card not found.</p>
    <?php } else { ?>
      <img src="images/gift-card.png" alt="<?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?>" class="details-image">

      <p><strong>Card ID:</strong> <?= $card["cardId"] ?></p>
      <p><strong>Card Name:</strong> <?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Card Type:</strong> <?= htmlspecialchars($card["cardType"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Card Value:</strong> $<?= number_format($card["cardValue"], 2) ?></p>
      <p><strong>Points Required:</strong> <?= number_format($card["points"]) ?></p>

      <?php if (hasRole([ROLE_ADMIN])) { ?>
        <p>
          <a href="card-update.php?card_id=<?= $card["cardId"] ?>">Update Gift Card</a> |
          <a href="card-delete.php?card_id=<?= $card["cardId"] ?>">Delete Gift Card</a>
        </p>
      <?php } ?>
      <?php if (hasRole(REDEEM_ROLES)) { ?>
        <p><a href="redeem.php?card_id=<?= $card["cardId"] ?>">Redeem this Gift Card</a></p>
      <?php } ?>
    <?php } ?>

    <p><a href="card-list.php">Return to Gift Card List</a></p>
  </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
