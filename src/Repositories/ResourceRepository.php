<?php

require_once __DIR__ . '/../Database/Database.php';

class ResourceRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM resources ORDER BY id DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(
        string $name,
        string $category,
        string $url
    ): void
    {
        $stmt = $this->db->prepare("
            INSERT INTO resources
            (
                name,
                category,
                url
            )
            VALUES
            (
                :name,
                :category,
                :url
            )
        ");

        $stmt->execute([
            'name' => $name,
            'category' => $category,
            'url' => $url
        ]);
    }
}