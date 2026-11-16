<?php
// Allowed Card Type values used by the dropdown and by server-side validation.
const CARD_TYPES = ["Food & Beverage", "Retail", "Entertainment", "Travel", "Electronics"];

// Returns a trimmed POST value, or "" if the value is missing or is not plain text.
function getPostValue(string $key): string
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

// Returns the card ID as an integer, or false if it is not a positive whole number.
function validateCardId($value)
{
    return filter_var($value, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
}

// Returns an array of error messages. An empty array means the Gift Card data is valid.
function validateGiftCard(string $cardName, string $cardType, string $cardValue, string $points): array
{
    $errors = [];

    if ($cardName === "") {
        $errors[] = "Card Name is required.";
    } elseif (mb_strlen($cardName) > 100) {
        $errors[] = "Card Name must be 100 characters or fewer.";
    }

    if (!in_array($cardType, CARD_TYPES, true)) {
        $errors[] = "Select a valid Card Type.";
    }

    if (!is_numeric($cardValue) || $cardValue <= 0) {
        $errors[] = "Card Value must be a positive number.";
    }

    if (filter_var($points, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) === false) {
        $errors[] = "Points Required must be a positive whole number.";
    }

    return $errors;
}
