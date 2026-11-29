<?php
// Session handling, login protection, and CSRF protection.
// A session is CREATED only by startSession(), which authenticate.php calls after a successful login.
// Protected pages only RESUME a session the browser already has.

// Session cookie settings used whenever a session is created or resumed.
function configureSession(): void
{
    // strict mode: PHP refuses session IDs it did not create.
    ini_set("session.use_strict_mode", "1");
    // httponly: JavaScript cannot read the session cookie.
    // samesite=Lax: the browser does not send the cookie with form posts from other sites.
    session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
}

// Creates a new session. Call only after the user has been authenticated.
function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        configureSession();
        session_start();
    }
}

// Resumes the existing session if the browser sent a session cookie. Never creates one.
function resumeSession(): void
{
    if (session_status() === PHP_SESSION_NONE && isset($_COOKIE[session_name()])) {
        configureSession();
        session_start();
    }
}

// Returns true when a user has logged in during this session.
function isLoggedIn(): bool
{
    return isset($_SESSION["userId"]);
}

// Removes all session values, deletes the session cookie, and destroys the session.
function endSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = [];
        session_destroy();
    }
    if (isset($_COOKIE[session_name()])) {
        $params = session_get_cookie_params();
        setcookie(session_name(), "", time() - 3600, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
    }
}

// Use at the top of every protected page. Sends unauthenticated users to the login page
// and stops the rest of the page from running. Unauthenticated visits never keep a session.
function requireLogin(string $loginPage = "login.php"): void
{
    resumeSession();
    if (!isLoggedIn()) {
        // Discard an empty or unknown session instead of keeping it for an unauthenticated user.
        endSession();
        header("Location: " . $loginPage);
        exit;
    }
}

// Returns the CSRF token for this session, creating it if needed.
function csrfToken(): string
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

// Replaces the CSRF token. Used after a successful change so the same form cannot be submitted twice.
function newCsrfToken(): void
{
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Stops the request unless the submitted CSRF token matches the session token.
function requireValidCsrfToken(): void
{
    $submitted = $_POST["csrf_token"] ?? "";
    $expected = $_SESSION["csrf_token"] ?? "";

    if (!is_string($submitted) || $expected === "" || !hash_equals($expected, $submitted)) {
        http_response_code(403);
        exit('<p>This form has expired or was already submitted. <a href="card-list.php">Return to Gift Card List</a></p>');
    }
}
