<?php

$path = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

// Mengarahkan request API ke endpoint
if (str_starts_with($path, '/api/')) {

    require __DIR__ . '/api/tasks.php';

    exit;
}

// Memeriksa file statis
if ($path !== '/') {

    $requestedFile = realpath(__DIR__ . $path);
    $publicRoot = realpath(__DIR__);

    if (
        $requestedFile !== false &&
        $publicRoot !== false &&
        str_starts_with(
            $requestedFile,
            $publicRoot . DIRECTORY_SEPARATOR
        ) &&
        is_file($requestedFile)
    ) {
        return false;
    }
}

// Mengarahkan request halaman utama
require __DIR__ . '/index.php';

exit;