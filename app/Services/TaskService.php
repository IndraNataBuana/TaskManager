<?php

require_once __DIR__ . '/../Models/Task.php';

class TaskService
{
    // Lokasi penyimpanan data JSON
    private string $storagePath;

    // Constructor
    public function __construct(string $storagePath)
    {
        $this->storagePath = $storagePath;

        // Memastikan folder penyimpanan tersedia
        $directory = dirname($this->storagePath);

        if (!is_dir($directory)) {
            if (!mkdir($directory, 0777, true) && !is_dir($directory)) {
                throw new RuntimeException(
                    "Folder penyimpanan gagal dibuat."
                );
            }
        }

        // Membuat file JSON apabila belum tersedia
        if (!file_exists($this->storagePath)) {
            if (file_put_contents($this->storagePath, '[]', LOCK_EX) === false) {
                throw new RuntimeException(
                    "File penyimpanan gagal dibuat."
                );
            }
        }
    }

    // Membaca seluruh data tugas dari JSON
    private function loadTasks(): array
    {
        if (!is_readable($this->storagePath)) {
            throw new RuntimeException(
                "File penyimpanan tidak dapat dibaca."
            );
        }

        $json = file_get_contents($this->storagePath);

        if ($json === false) {
            throw new RuntimeException(
                "Gagal membaca data tugas."
            );
        }

        // Menangani file JSON yang kosong
if (trim($json) === '') {

    if (
        file_put_contents(
            $this->storagePath,
            '[]',
            LOCK_EX
        ) === false
    ) {
        throw new RuntimeException(
            "Gagal menginisialisasi data tugas."
        );
    }

    return [];
}

        try {
            $data = json_decode(
                $json,
                true,
                512,
                JSON_THROW_ON_ERROR
            );

        } catch (JsonException $e) {
            throw new RuntimeException(
                "Data penyimpanan JSON rusak.",
                0,
                $e
            );
        }

        if (!is_array($data)) {
            throw new RuntimeException(
                "Format data penyimpanan tidak valid."
            );
        }

        $tasks = [];

        // Perulangan untuk mengubah data array menjadi object Task
        foreach ($data as $item) {
            if (!is_array($item)) {
                throw new RuntimeException(
                    "Format salah satu data tugas tidak valid."
                );
            }

            $tasks[] = Task::fromArray($item);
        }

        return $tasks;
    }

    // Menyimpan seluruh object Task ke file JSON
    private function saveTasks(array $tasks): void
    {
        $data = [];

        foreach ($tasks as $task) {
            if (!$task instanceof Task) {
                throw new InvalidArgumentException(
                    "Data harus berupa object Task."
                );
            }

            $data[] = $task->toArray();
        }

        try {
            $json = json_encode(
                $data,
                JSON_PRETTY_PRINT |
                JSON_UNESCAPED_UNICODE |
                JSON_THROW_ON_ERROR
            );

        } catch (JsonException $e) {
            throw new RuntimeException(
                "Gagal mengubah data menjadi JSON.",
                0,
                $e
            );
        }

        if (file_put_contents(
            $this->storagePath,
            $json,
            LOCK_EX
        ) === false) {
            throw new RuntimeException(
                "Data tugas gagal disimpan."
            );
        }
    }

    // Mengambil nilai string dari input
    private function getStringInput(
        array $data,
        string $field,
        string $default
    ): string {
        if (!array_key_exists($field, $data)) {
            return $default;
        }

        if (!is_string($data[$field])) {
            throw new InvalidArgumentException(
                ucfirst($field) . " harus berupa teks."
            );
        }

        return $data[$field];
    }

    // READ: Mengambil seluruh tugas
    public function getAllTasks(): array
    {
        return $this->loadTasks();
    }

    // READ: Mengambil tugas berdasarkan ID
    public function getTaskById(int $id): Task
    {
        if ($id <= 0) {
            throw new InvalidArgumentException(
                "ID tugas tidak valid."
            );
        }

        $tasks = $this->loadTasks();

        foreach ($tasks as $task) {
            if ($task->getId() === $id) {
                return $task;
            }
        }

        throw new OutOfBoundsException(
            "Data tugas dengan ID $id tidak ditemukan."
        );
    }

    // CREATE: Menambahkan tugas baru
    public function createTask(array $data): Task
    {
        $tasks = $this->loadTasks();

        // Menghasilkan ID berikutnya
        $nextId = 1;

        foreach ($tasks as $task) {
            if ($task->getId() >= $nextId) {
                $nextId = $task->getId() + 1;
            }
        }

        $title = $this->getStringInput(
            $data,
            'title',
            ''
        );

        $description = $this->getStringInput(
            $data,
            'description',
            ''
        );

        $priority = $this->getStringInput(
            $data,
            'priority',
            'Sedang'
        );

        $status = $this->getStringInput(
            $data,
            'status',
            'To Do'
        );

        $dueDate = $data['dueDate'] ?? null;

        if ($dueDate !== null && !is_string($dueDate)) {
            throw new InvalidArgumentException(
                "Tanggal deadline harus berupa teks."
            );
        }

        // Membuat object Task
        $task = new Task(
            $nextId,
            $title,
            $description,
            $priority,
            $status,
            $dueDate
        );

        // Menambahkan object ke array
        $tasks[] = $task;

        // Menyimpan perubahan
        $this->saveTasks($tasks);

        return $task;
    }

    // UPDATE: Memperbarui tugas
    public function updateTask(int $id, array $data): Task
    {
        $tasks = $this->loadTasks();

        foreach ($tasks as $index => $task) {

            if ($task->getId() === $id) {

                $current = $task->toArray();

                // Mengambil data baru atau mempertahankan data lama
                $title = $this->getStringInput(
                    $data,
                    'title',
                    $current['title']
                );

                $description = $this->getStringInput(
                    $data,
                    'description',
                    $current['description']
                );

                $priority = $this->getStringInput(
                    $data,
                    'priority',
                    $current['priority']
                );

                $status = $this->getStringInput(
                    $data,
                    'status',
                    $current['status']
                );

                $dueDate = array_key_exists('dueDate', $data)
                    ? $data['dueDate']
                    : $current['dueDate'];

                if ($dueDate !== null && !is_string($dueDate)) {
                    throw new InvalidArgumentException(
                        "Tanggal deadline harus berupa teks."
                    );
                }

                // Membuat object baru dengan ID yang sama
                $updatedTask = new Task(
                    $id,
                    $title,
                    $description,
                    $priority,
                    $status,
                    $dueDate,
                    $current['createdAt']
                );

                // Mengganti data lama
                $tasks[$index] = $updatedTask;

                $this->saveTasks($tasks);

                return $updatedTask;
            }
        }

        throw new OutOfBoundsException(
            "Data tugas dengan ID $id tidak ditemukan."
        );
    }

    // DELETE: Menghapus tugas
    public function deleteTask(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException(
                "ID tugas tidak valid."
            );
        }

        $tasks = $this->loadTasks();
        $found = false;

        foreach ($tasks as $index => $task) {

            if ($task->getId() === $id) {

                unset($tasks[$index]);
                $found = true;

                break;
            }
        }

        if (!$found) {
            throw new OutOfBoundsException(
                "Data tugas dengan ID $id tidak ditemukan."
            );
        }

        // Merapikan kembali indeks array
        $tasks = array_values($tasks);

        $this->saveTasks($tasks);

        return true;
    }

    // Menghitung statistik tugas
    public function getStatistics(): array
    {
        $tasks = $this->loadTasks();

        $statistics = [
            'total' => count($tasks),
            'todo' => 0,
            'inProgress' => 0,
            'completed' => 0
        ];

        // Menghitung tugas berdasarkan status
        for ($i = 0; $i < count($tasks); $i++) {

            $task = $tasks[$i];
        
            switch ($task->getStatus()) {
        
                case 'To Do':
                    $statistics['todo']++;
                    break;
        
                case 'Proses':
                    $statistics['inProgress']++;
                    break;
        
                case 'Selesai':
                    $statistics['completed']++;
                    break;
            }
        }

        // Menghitung persentase penyelesaian
        $statistics['completionRate'] =
            $statistics['total'] > 0
                ? round(
                    ($statistics['completed'] / $statistics['total']) * 100,
                    2
                )
                : 0;

        return $statistics;
    }
}
