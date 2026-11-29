<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/authorization.php";

// Customer only.
requireRole([ROLE_CUSTOMER]);

// The customer is identified ONLY from the session, never from a URL parameter,
// so one customer cannot view another customer's profile or points.
$userId = $_SESSION["userId"];

$stmt = $pdo->prepare("SELECT userId, userName, firstName, lastName, role FROM USER WHERE userId = :userId");
$stmt->execute(["userId" => $userId]);
$user = $stmt->fetch();

$account = getAccountForUser($pdo, $userId);

$redemptions = [];
if ($account) {
    $stmt = $pdo->prepare(
        "SELECT REDEMPTION.redeemId, REDEMPTION.date, REDEMPTION.pointsRedeemed, GIFTCARD.cardName
         FROM REDEMPTION
         JOIN GIFTCARD ON GIFTCARD.cardId = REDEMPTION.cardId
         WHERE REDEMPTION.accountId = :accountId
         ORDER BY REDEMPTION.redeemId DESC"
    );
    $stmt->execute(["accountId" => $account["accountId"]]);
    $redemptions = $stmt->fetchAll();
}

$pageTitle = "My Profile";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/nav.php";
?>
  <main class="page">
    <h1>My Profile</h1>

    <p><strong>Name:</strong> <?= htmlspecialchars($user["firstName"] . " " . $user["lastName"], ENT_QUOTES, "UTF-8") ?></p>
    <p><strong>Username:</strong> <?= htmlspecialchars($user["userName"], ENT_QUOTES, "UTF-8") ?></p>
    <p><strong>Role:</strong> <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>

    <?php if (!$account) { ?>
      <p class="error">No rewards account is linked to your login.</p>
    <?php } else { ?>
      <p><strong>Account ID:</strong> <?= $account["accountId"] ?></p>
      <p><strong>Account Type:</strong> <?= htmlspecialchars($account["accountType"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Available Points:</strong> <?= number_format($account["points"]) ?></p>

      <h2>Redemption History</h2>
      <?php if (count($redemptions) === 0) { ?>
        <p>No gift cards redeemed yet.</p>
      <?php } else { ?>
        <table>
          <tr>
            <th>Redemption ID</th>
            <th>Date</th>
            <th>Gift Card</th>
            <th>Points Redeemed</th>
          </tr>
          <?php foreach ($redemptions as $redemption) { ?>
            <tr>
              <td><?= $redemption["redeemId"] ?></td>
              <td><?= htmlspecialchars($redemption["date"], ENT_QUOTES, "UTF-8") ?></td>
              <td><?= htmlspecialchars($redemption["cardName"], ENT_QUOTES, "UTF-8") ?></td>
              <td><?= number_format($redemption["pointsRedeemed"]) ?></td>
            </tr>
          <?php } ?>
        </table>
      <?php } ?>
    <?php } ?>

    <p><a href="redeem.php">Redeem a Gift Card</a></p>
  </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
