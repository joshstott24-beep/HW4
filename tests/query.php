<?php
// Command-line helper for checking the database during testing. It does not run in the browser.
// Usage (from the repository root):  php tests/query.php "SELECT * FROM USER"
if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/../includes/db.php";

$sql = $argv[1] ?? "";
if ($sql === "") {
    echo "Usage: php tests/query.php \"SELECT * FROM USER\"\n";
    exit(1);
}

$rows = $pdo->query($sql)->fetchAll();
if (count($rows) === 0) {
    echo "(no rows)\n";
    exit;
}

echo implode(" | ", array_keys($rows[0])) . "\n";
foreach ($rows as $row) {
    echo implode(" | ", $row) . "\n";
}
