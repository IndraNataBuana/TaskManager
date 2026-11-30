
<?php

require_once __DIR__ . '/../app/Services/TaskService.php';

$storagePath = __DIR__ . '/temp_tasks.json';

try {

    // Membuat service dengan file pengujian terpisah
    $service = new TaskService($storagePath);

    echo "=== PENGUJIAN TASK SERVICE ===\n\n";

    // CREATE
    echo "1. MENAMBAHKAN TUGAS\n";

    $task1 = $service->createTask([
        'title' => 'Mengerjakan Tugas Kompre',
        'description' => 'Membuat website Task Manager',
        'priority' => 'Tinggi',
        'status' => 'Proses',
        'dueDate' => '2026-12-10'
    ]);

    $task2 = $service->createTask([
        'title' => 'Belajar PHP',
        'description' => 'Mempelajari fundamental PHP',
        'priority' => 'Sedang',
        'status' => 'To Do'
    ]);

    echo "Berhasil menambahkan 2 tugas.\n";

    // READ
    echo "\n2. MENAMPILKAN SELURUH TUGAS\n";

    $tasks = $service->getAllTasks();

    foreach ($tasks as $task) {
        echo $task->getId() . ". ";
        echo $task->getTitle() . " - ";
        echo $task->getStatus() . "\n";
    }

    // READ BY ID
    echo "\n3. MENCARI TUGAS BERDASARKAN ID\n";

    $selectedTask = $service->getTaskById(1);

    echo "Tugas ditemukan: ";
    echo $selectedTask->getTitle() . "\n";

    // UPDATE
    echo "\n4. MEMPERBARUI TUGAS\n";

    $updatedTask = $service->updateTask(1, [
        'status' => 'Selesai'
    ]);

    echo "Status terbaru: ";
    echo $updatedTask->getStatus() . "\n";

    // STATISTICS
    echo "\n5. MENGHITUNG STATISTIK\n";

    $statistics = $service->getStatistics();

    print_r($statistics);

    // DELETE
    echo "\n6. MENGHAPUS TUGAS\n";

    $service->deleteTask(2);

    echo "Tugas ID 2 berhasil dihapus.\n";

    echo "Jumlah tugas tersisa: ";
    echo count($service->getAllTasks()) . "\n";

    // ERROR HANDLING
    echo "\n7. MENGUJI DATA YANG TIDAK DITEMUKAN\n";

    try {

        $service->getTaskById(999);

    } catch (OutOfBoundsException $e) {

        echo "ERROR BERHASIL DITANGANI: ";
        echo $e->getMessage() . "\n";
    }

    echo "\n=== SELURUH PENGUJIAN SELESAI ===\n";

} catch (Throwable $e) {

    echo "\nPENGUJIAN GAGAL: ";
    echo $e->getMessage() . "\n";

} finally {

    // Membersihkan file pengujian
    if (file_exists($storagePath)) {
        unlink($storagePath);
    }
}
