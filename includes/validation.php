<?php
// Allowed Card Type values used by the dropdown and by server-side validation.
const CARD_TYPES = ["Food & Beverage", "Retail", "Entertainment", "Travel", "Electronics"];

// Returns a trimmed POST value, or "" if the value is missing or is not plain text.
function getPostValue(string $key): string
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

// Returns an array of error messages for the Add Customer form. An empty array means the data is valid.
function validateCustomer(string $firstName, string $lastName, string $userName, string $password): array
{
    $errors = [];

    if ($firstName === "" || mb_strlen($firstName) > 100) {
        $errors[] = "First Name is required (100 characters or fewer).";
    }

    if ($lastName === "" || mb_strlen($lastName) > 100) {
        $errors[] = "Last Name is required (100 characters or fewer).";
    }

    if (!preg_match('/^[A-Za-z0-9]{3,50}$/', $userName)) {
        $errors[] = "Username must be 3 to 50 letters or numbers.";
    }

    // password_hash() (bcrypt) uses at most 72 bytes of a password.
    if (strlen($password) < 8 || strlen($password) > 72) {
        $errors[] = "Password must be 8 to 72 characters.";
    }

    return $errors;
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
