<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/authorization.php";

// Admin and Customer may view the list.
requireLogin();

$cards = $pdo->query("SELECT cardId, cardName, points FROM GIFTCARD ORDER BY cardId")->fetchAll();

$pageTitle = "Gift Card List";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/nav.php";
?>
  <main class="page">
    <h1>Gift Card List</h1>

    <table>
      <caption>Gift cards available for reward points</caption>
      <tr>
        <th>Image</th>
        <th>Card Name</th>
        <th>Points Required</th>
      </tr>
      <?php foreach ($cards as $card) { ?>
        <tr>
          <td><img src="images/gift-card.png" alt="<?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?>" class="card-image"></td>
          <td><a href="card-details.php?card_id=<?= $card["cardId"] ?>"><?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?></a></td>
          <td><?= number_format($card["points"]) ?></td>
        </tr>
      <?php } ?>
    </table>
  </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
