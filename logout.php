<?php
// Ends the session and returns the user to the login page.
require_once __DIR__ . "/includes/auth.php";

// Resume the current session (if any) so it can be destroyed. A new session is never created here.
resumeSession();

// Remove all session values, expire the session cookie, and destroy the session data on the server.
endSession();

header("Location: login.php");
exit;
