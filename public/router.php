
<?php

$path = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

// Mengarahkan semua endpoint API
if (str_starts_with($path, '/api/')) {

    require __DIR__ . '/api/tasks.php';

    return true;
}

// Mengizinkan akses file statis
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

// Halaman utama akan dibuat pada tahap frontend
if (file_exists(__DIR__ . '/index.php')) {

    require __DIR__ . '/index.php';

} else {

    echo "Task Manager API Server Aktif";
}

return true;
