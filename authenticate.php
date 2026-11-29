<?php
// Processes the login form (POST only).
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/validation.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$userName = getPostValue("userName");
// Passwords are not trimmed: spaces are part of the password.
$password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

// 1. Find the user by username with a prepared statement.
$stmt = $pdo->prepare("SELECT userId, userName, password, role FROM USER WHERE userName = :userName");
$stmt->execute(["userName" => $userName]);
$user = $stmt->fetch();

// 2. Compare the submitted password with the stored hash.
if ($user && password_verify($password, $user["password"])) {
    // 3. Create the session only after successful authentication.
    startSession();
    // 4. Give the logged-in user a new session ID (prevents session fixation).
    session_regenerate_id(true);
    // 5. Store only what is needed to identify the user and role.
    $_SESSION["userId"] = (int) $user["userId"];
    $_SESSION["userName"] = $user["userName"];
    $_SESSION["role"] = $user["role"];

    // Requirements Document use case 1: after login, the user is forwarded to card-list.
    header("Location: card-list.php");
    exit;
}

// Same general message whether the username or the password was wrong.
header("Location: login.php?error=1");
exit;
