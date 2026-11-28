<?php
// Shared PDO connection to the SQLite database.
$pdo = new PDO("sqlite:" . __DIR__ . "/../database/rewards.db");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Returns one Gift Card record as an array, or false if it does not exist.
function getGiftCard(PDO $pdo, int $cardId)
{
    $stmt = $pdo->prepare("SELECT * FROM GIFTCARD WHERE cardId = :cardId");
    $stmt->execute(["cardId" => $cardId]);
    return $stmt->fetch();
}
