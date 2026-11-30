
<?php

require_once __DIR__ . '/../app/Models/Task.php';

echo "=== PENGUJIAN OOP TASK MANAGER ===\n\n";

try {

    // Membuat object Task
    $task = new Task(
        1,
        "Mengerjakan Tugas Kompre",
        "Membuat website Task Manager",
        "Tinggi",
        "Proses",
        "2026-12-10"
    );

    // Mengambil data object
    echo "ID: " . $task->getId() . "\n";
    echo "Judul: " . $task->getTitle() . "\n";
    echo "Prioritas: " . $task->getPriority() . "\n";
    echo "Status: " . $task->getStatus() . "\n";

    // Mengubah object menjadi array
    $data = $task->toArray();

    echo "\nData Array:\n";
    print_r($data);

    // Menguji perubahan data
    $task->setStatus("Selesai");

    echo "\nStatus setelah diperbarui: ";
    echo $task->getStatus() . "\n";

    // Menguji validasi input kosong
    $task->setTitle("");

} catch (InvalidArgumentException $e) {

    echo "\nERROR BERHASIL DITANGANI: ";
    echo $e->getMessage() . "\n";

} catch (Throwable $e) {

    echo "\nKESALAHAN: ";
    echo $e->getMessage() . "\n";
}
