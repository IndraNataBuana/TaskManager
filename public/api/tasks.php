
<?php

require_once __DIR__ . '/../../app/Services/TaskService.php';
require_once __DIR__ . '/../../app/Helpers/JsonResponse.php';

// Mengatur header respons
header('Content-Type: application/json; charset=utf-8');

// Membaca HTTP Method
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// Mengambil URL endpoint
$path = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

$path = rtrim($path, '/') ?: '/';

// Menentukan ID tugas dari URL
$id = null;

if ($path === '/api/tasks') {

    $id = null;

} elseif (preg_match(
    '#^/api/tasks/(\d+)$#',
    $path,
    $matches
)) {

    $id = (int) $matches[1];

} else {

    JsonResponse::error(
        'Endpoint tidak ditemukan.',
        404
    );
}

// Menentukan HTTP Method yang diperbolehkan
$allowedMethods = $id === null
    ? ['GET', 'POST']
    : ['GET', 'PUT', 'DELETE'];

if (!in_array($method, $allowedMethods, true)) {

    header('Allow: ' . implode(', ', $allowedMethods));

    JsonResponse::error(
        'Metode request tidak didukung.',
        405
    );
}

// Fungsi membaca request JSON
function readJsonRequestBody(): array
{
    $rawBody = file_get_contents('php://input');

    if ($rawBody === false || trim($rawBody) === '') {
        throw new InvalidArgumentException(
            'Request body wajib diisi.'
        );
    }

    $decoded = json_decode(
        $rawBody,
        false,
        512,
        JSON_THROW_ON_ERROR
    );

    if (!$decoded instanceof stdClass) {
        throw new InvalidArgumentException(
            'Format request harus berupa objek JSON.'
        );
    }

    return get_object_vars($decoded);
}

try {

    // Menghubungkan API dengan TaskService
    $service = new TaskService(
        __DIR__ . '/../../storage/tasks.json'
    );

    switch ($method) {

        // ==================================
        // GET: MENAMPILKAN DATA TUGAS
        // ==================================

        case 'GET':

            if ($id === null) {

                $tasks = array_map(
                    fn($task) => $task->toArray(),
                    $service->getAllTasks()
                );

                JsonResponse::success(
                    'Daftar tugas berhasil diambil.',
                    ['tasks' => $tasks]
                );

            } else {

                $task = $service->getTaskById($id);

                JsonResponse::success(
                    'Detail tugas berhasil diambil.',
                    ['task' => $task->toArray()]
                );
            }

            break;

        // ==================================
        // POST: MENAMBAHKAN DATA TUGAS
        // ==================================

        case 'POST':

            $input = readJsonRequestBody();

            $task = $service->createTask($input);

            JsonResponse::success(
                'Tugas berhasil ditambahkan.',
                ['task' => $task->toArray()],
                201
            );

            break;

        // ==================================
        // PUT: MEMPERBARUI DATA TUGAS
        // ==================================

        case 'PUT':

            $input = readJsonRequestBody();

            $task = $service->updateTask(
                $id,
                $input
            );

            JsonResponse::success(
                'Tugas berhasil diperbarui.',
                ['task' => $task->toArray()]
            );

            break;

        // ==================================
        // DELETE: MENGHAPUS DATA TUGAS
        // ==================================

        case 'DELETE':

            $service->deleteTask($id);

            JsonResponse::success(
                'Tugas berhasil dihapus.',
                ['id' => $id]
            );

            break;
    }

} catch (JsonException $e) {

    JsonResponse::error(
        'Format JSON yang dikirim tidak valid.',
        400
    );

} catch (InvalidArgumentException $e) {

    JsonResponse::error(
        $e->getMessage(),
        400
    );

} catch (OutOfBoundsException $e) {

    JsonResponse::error(
        $e->getMessage(),
        404
    );

} catch (Throwable $e) {

    // Mencatat detail error di log server
    error_log($e->getMessage());

    JsonResponse::error(
        'Terjadi kesalahan internal pada server.',
        500
    );
}
