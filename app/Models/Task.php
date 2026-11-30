
<?php

// Memanggil class induk
require_once __DIR__ . '/../Core/BaseModel.php';

class Task extends BaseModel
{
    // Properti dengan encapsulation
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private ?string $dueDate;
    private string $createdAt;

    // Constructor
    public function __construct(
        int $id,
        string $title,
        string $description = '',
        string $priority = 'Sedang',
        string $status = 'To Do',
        ?string $dueDate = null,
        ?string $createdAt = null
    ) {
        // Menggunakan constructor class induk
        parent::__construct($id);

        $this->setTitle($title);
        $this->setDescription($description);
        $this->setPriority($priority);
        $this->setStatus($status);
        $this->setDueDate($dueDate);

        $this->createdAt = $createdAt ?? date('Y-m-d H:i:s');
    }

    // Mengatur judul tugas
    public function setTitle(string $title): void
    {
        $title = trim($title);

        if ($title === '') {
            throw new InvalidArgumentException(
                "Judul tugas wajib diisi."
            );
        }

        if (strlen($title) > 100) {
            throw new InvalidArgumentException(
                "Judul maksimal 100 karakter."
            );
        }

        $this->title = $title;
    }

    // Mengatur deskripsi
    public function setDescription(string $description): void
    {
        $this->description = trim($description);
    }

    // Mengatur prioritas
    public function setPriority(string $priority): void
    {
        $allowedPriorities = [
            'Rendah',
            'Sedang',
            'Tinggi'
        ];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException(
                "Prioritas tugas tidak valid."
            );
        }

        $this->priority = $priority;
    }

    // Mengatur status
    public function setStatus(string $status): void
    {
        $allowedStatuses = [
            'To Do',
            'Proses',
            'Selesai'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException(
                "Status tugas tidak valid."
            );
        }

        $this->status = $status;
    }

    // Mengatur tanggal deadline
    public function setDueDate(?string $dueDate): void
    {
        if ($dueDate === null || trim($dueDate) === '') {
            $this->dueDate = null;
            return;
        }

        $dueDate = trim($dueDate);

        if (
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate) ||
            !checkdate(
                (int) substr($dueDate, 5, 2),
                (int) substr($dueDate, 8, 2),
                (int) substr($dueDate, 0, 4)
            )
        ) {
            throw new InvalidArgumentException(
                "Format tanggal tidak valid."
            );
        }

        $this->dueDate = $dueDate;
    }

    // Getter setiap properti
    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getDueDate(): ?string
    {
        return $this->dueDate;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    // Mengubah object menjadi associative array
    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'status' => $this->status,
            'dueDate' => $this->dueDate,
            'createdAt' => $this->createdAt
        ];
    }

    // Membuat object Task dari associative array
    public static function fromArray(array $data): self
    {
        return new self(
            (int) ($data['id'] ?? 0),
            (string) ($data['title'] ?? ''),
            (string) ($data['description'] ?? ''),
            (string) ($data['priority'] ?? 'Sedang'),
            (string) ($data['status'] ?? 'To Do'),
            isset($data['dueDate'])
                ? (string) $data['dueDate']
                : null,
            isset($data['createdAt'])
                ? (string) $data['createdAt']
                : null
        );
    }
}
