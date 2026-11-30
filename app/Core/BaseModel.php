
<?php

abstract class BaseModel
{
    // Encapsulation: properti dibuat private
    private int $id;

    // Constructor untuk menginisialisasi ID
    public function __construct(int $id)
    {
        if ($id <= 0) {
            throw new InvalidArgumentException(
                "ID harus berupa angka positif."
            );
        }

        $this->id = $id;
    }

    // Getter untuk membaca ID
    public function getId(): int
    {
        return $this->id;
    }
}
