<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/validation.php";
require_once __DIR__ . "/includes/authorization.php";

// Requirements Document use case 8 allows Customer and Admin to redeem gift cards.
requireRole(REDEEM_ROLES);

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: redeem.php");
    exit;
}

// Reject forged requests, then replace the token so a refresh or double-click
// cannot submit the same redemption twice.
requireValidCsrfToken();
newCsrfToken();

date_default_timezone_set("America/Denver");

// 1. Identify the logged-in user from the session (never from the form).
$account = getAccountForUser($pdo, $_SESSION["userId"]);

// 2. Retrieve the selected gift card safely and confirm it exists.
$cardId = validateCardId($_POST["card_id"] ?? "");
$card = false;
if ($cardId !== false) {
    $card = getGiftCard($pdo, $cardId);
}

$success = false;
$error = "";
$redemption = null;

if (!$account) {
    $error = "No rewards account is linked to your login.";
} elseif (!$card) {
    $error = "The selected gift card does not exist.";
} elseif ($account["points"] < $card["points"]) {
    // 3. Confirm the account has enough points.
    $error = "Insufficient points. " . $card["cardName"] . " requires " . number_format($card["points"])
        . " points, but your account has " . number_format($account["points"]) . " points.";
} else {
    // 4. Deduct the points and insert the REDEMPTION record as one transaction.
    try {
        $pdo->beginTransaction();

        // Deduct only if the balance is still high enough, so the balance can never go below zero.
        $stmt = $pdo->prepare(
            "UPDATE ACCOUNT SET points = points - :cost WHERE accountId = :accountId AND points >= :cost"
        );
        $stmt->execute(["cost" => $card["points"], "accountId" => $account["accountId"]]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException("Insufficient points.");
        }

        $stmt = $pdo->prepare(
            "INSERT INTO REDEMPTION (date, accountId, cardId, pointsRedeemed)
             VALUES (:date, :accountId, :cardId, :pointsRedeemed)"
        );
        $stmt->execute([
            "date" => date("Y-m-d H:i:s"),
            "accountId" => $account["accountId"],
            "cardId" => $card["cardId"],
            "pointsRedeemed" => $card["points"]
        ]);
        $redeemId = (int) $pdo->lastInsertId();

        // Both changes succeeded: save them together.
        $pdo->commit();
        $success = true;

        $stmt = $pdo->prepare("SELECT * FROM REDEMPTION WHERE redeemId = :redeemId");
        $stmt->execute(["redeemId" => $redeemId]);
        $redemption = $stmt->fetch();
        $account = getAccountForUser($pdo, $_SESSION["userId"]);
    } catch (Exception $e) {
        // Any failure: undo every change made in this transaction.
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = "The redemption could not be completed. No points were deducted.";
        $account = getAccountForUser($pdo, $_SESSION["userId"]);
    }
}

$pageTitle = $success ? "Redemption Successful" : "Redemption Unsuccessful";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/nav.php";
?>
  <main class="page narrow">
    <?php if ($success) { ?>
      <h1>Redemption Successful</h1>
      <p class="success">Your gift card has been redeemed.</p>
      <p><strong>Redemption ID:</strong> <?= $redemption["redeemId"] ?></p>
      <p><strong>Date:</strong> <?= htmlspecialchars($redemption["date"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Gift Card:</strong> <?= htmlspecialchars($card["cardName"], ENT_QUOTES, "UTF-8") ?></p>
      <p><strong>Card Value:</strong> $<?= number_format($card["cardValue"], 2) ?></p>
      <p><strong>Points Redeemed:</strong> <?= number_format($redemption["pointsRedeemed"]) ?></p>
      <p><strong>Updated Point Balance:</strong> <?= number_format($account["points"]) ?></p>
    <?php } else { ?>
      <h1>Redemption Unsuccessful</h1>
      <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
      <?php if ($account) { ?>
        <p><strong>Current Point Balance:</strong> <?= number_format($account["points"]) ?></p>
      <?php } ?>
    <?php } ?>

    <p><a href="redeem.php">Redeem another Gift Card</a></p>
  </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
