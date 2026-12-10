<?php

// Artisan's local server normally serves existing public files directly.
$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$legacyProofs = realpath(__DIR__.'/public/storage/payment_proofs');
$requested = realpath(__DIR__.'/public'.$uri);
if ($legacyProofs !== false && $requested !== false
    && strncasecmp($requested.DIRECTORY_SEPARATOR, $legacyProofs.DIRECTORY_SEPARATOR, strlen($legacyProofs) + 1) === 0) {
    http_response_code(404);

    return true;
}

return require __DIR__.'/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php';
