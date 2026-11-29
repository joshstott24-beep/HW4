<?php
// Role-based authorization. Every check runs on the server, so typing a URL directly
// cannot bypass it.
require_once __DIR__ . "/auth.php";

const ROLE_ADMIN = "Admin";
const ROLE_CUSTOMER = "Customer";

// Requirements Document use case 8 (Redeem gift cards) lists both Customer and Admin.
const REDEEM_ROLES = [ROLE_CUSTOMER, ROLE_ADMIN];

// Returns true when the logged-in user has one of the given roles.
function hasRole(array $roles): bool
{
    return isLoggedIn() && in_array($_SESSION["role"], $roles, true);
}

// Use at the top of a page that only some roles may use.
// Not logged in: redirect to login. Wrong role: show "Access Denied" (HTTP 403) and stop.
function requireRole(array $roles): void
{
    requireLogin();

    if (!hasRole($roles)) {
        http_response_code(403);
        $pageTitle = "Access Denied";
        require_once __DIR__ . "/header.php";
        require_once __DIR__ . "/nav.php";
        echo '  <main class="page narrow">' . "\n";
        echo '    <h1>Access Denied</h1>' . "\n";
        echo '    <p class="error">You do not have permission to view this page.</p>' . "\n";
        echo '    <p><a href="card-list.php">Return to Gift Card List</a></p>' . "\n";
        echo '  </main>' . "\n";
        require_once __DIR__ . "/footer.php";
        exit;
    }
}
