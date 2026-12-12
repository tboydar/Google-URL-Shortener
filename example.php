<?php
// The API is retired. This example is deliberately offline.
require_once __DIR__ . '/GoogleURL.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

echo "Historical Google URL Shortener example. No request was sent.\n";
