<?php
// Router for PHP's built-in development server. Start the server with:
//     php -S 0.0.0.0:8000 router.php
// The built-in server ignores .htaccess files, so this router blocks web access to files that
// must stay private: the SQLite database and SQL scripts, the shared include files, the
// command-line test helper, and hidden folders such as .git. Every other request is served normally.

$path = urldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH) ?? "/");

// Resolve "..", "." and links so a request cannot sneak around the rules below.
$file = realpath(__DIR__ . $path);
$relative = ($file === false) ? $path : substr($file, strlen(__DIR__));
$relative = str_replace("\\", "/", $relative);

$blockedFolders = ["/database/", "/includes/"];
$blockedFiles = ["/router.php", "/tests/query.php"];

$blocked = in_array($relative, $blockedFiles, true) || strpos($relative, "/.") !== false;
foreach ($blockedFolders as $folder) {
    if (strpos($relative . "/", $folder) === 0) {
        $blocked = true;
    }
}

if ($blocked) {
    http_response_code(404);
    echo "Not Found";
    return true;
}

// Not blocked: let the built-in server handle the request as usual.
return false;
