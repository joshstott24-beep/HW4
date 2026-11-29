<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/validation.php";
require_once __DIR__ . "/includes/authorization.php";

// Requirements Document use case 8 allows Customer and Admin to redeem gift cards.
requireRole(REDEEM_ROLES);

// The account always comes from the logged-in user in the session.
$account = getAccountForUser($pdo, $_SESSION["userId"]);

// Step 2 (confirm) when a card is selected; otherwise step 1 (choose a card).
$selecting = isset($_GET["card_id"]);
$cardId = false;
$card = false;
if ($selecting) {
    $cardId = validateCardId($_GET["card_id"]);
    if ($cardId !== false) {
        $card = getGiftCard($pdo, $cardId);
    }
} else {
    $cards = $pdo->query("SELECT cardId, cardName, cardValue, points FROM GIFTCARD ORDER BY cardId")->fetchAll();
}

$pageTitle = "Redeem Gift Card";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/nav.php";
?>
  <main class="page">
    <h1>Redeem Gift Card</h1>

    <?php if (!$account) { ?>
      <p class="error">No rewards account is linked to your login, so gift cards cannot be redeemed.</p>
    <?php } elseif (!$selecting) { ?>
      <p><strong>Your available points:</strong> <?= number_format($account["points"]) ?></p>

      <table>
        <caption>Select a gift card to redeem</caption>
        <tr>
          <th>Card Name</th>
          <th>Card Value</th>
          <th>Points Required</th>
          <th></th>
        </tr>
        <?php foreach ($cards as $item) { ?>
          <tr>
            <td><?= htmlspecialchars($item["cardName"], ENT_QUOTES, "UTF-8") ?></td>
            <td>$<?= number_format($item["cardValue"], 2) ?></td>
            <td><?= number_format($item["points"]) ?></td>
            <td><a href="redeem.php?card_id=<?= $item["cardId"] ?>">Select</a></td>
          </tr>
        <?php } ?>
      </table>
    <?php } elseif ($cardId === false) { ?>
      <p class="error">Invalid gift card ID.</p>
      <p><a href="redeem.php">Return to Redeem Gift Card</a></p>
    <?php } elseif (!$card) { ?>
      <p class="error">Gift card not found.</p>
      <p><a href="redeem.php">Return to Redeem Gift Card</a></p>
    <?php } else { ?>
      <h2>Confirm Redemption</h2>
      <img src="images/gift-card.png" alt="<?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?>" class="details-image">

      <p><strong>Gift Card:</strong> <?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Card Value:</strong> $<?= number_format($card["cardValue"], 2) ?></p>
      <p><strong>Points Required:</strong> <?= number_format($card["points"]) ?></p>
      <p><strong>Your available points:</strong> <?= number_format($account["points"]) ?></p>

      <?php if ($account["points"] < $card["points"]) { ?>
        <p class="error">You do not have enough points for this gift card.</p>
      <?php } ?>

      <form action="process-redemption.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">
        <input type="hidden" name="card_id" value="<?= $card["cardId"] ?>">
        <div class="actions">
          <button type="submit">Confirm Redemption</button>
          <a href="redeem.php" class="cancel">Cancel</a>
        </div>
      </form>
    <?php } ?>
  </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
