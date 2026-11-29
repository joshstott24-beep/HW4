<?php
// Shared PDO connection to the SQLite database.
$pdo = new PDO("sqlite:" . __DIR__ . "/../database/rewards.db");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// SQLite checks FOREIGN KEY rules only when this is turned on for each connection.
$pdo->exec("PRAGMA foreign_keys = ON");

// Returns one Gift Card record as an array, or false if it does not exist.
function getGiftCard(PDO $pdo, int $cardId)
{
    $stmt = $pdo->prepare("SELECT * FROM GIFTCARD WHERE cardId = :cardId");
    $stmt->execute(["cardId" => $cardId]);
    return $stmt->fetch();
}

// Returns the rewards ACCOUNT linked to a USER (USER 1 --< ACCOUNT), or false if none exists.
// Each user in this application has one account; if more exist, the first one is used.
function getAccountForUser(PDO $pdo, int $userId)
{
    $stmt = $pdo->prepare("SELECT * FROM ACCOUNT WHERE userId = :userId ORDER BY accountId LIMIT 1");
    $stmt->execute(["userId" => $userId]);
    return $stmt->fetch();
}
