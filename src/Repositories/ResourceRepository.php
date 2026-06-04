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
    string $url,
    ?string $githubRepo = null
): void
{
    $stmt = $this->db->prepare("
        INSERT INTO resources
        (
            name,
            category,
            url,
            github_repo
        )
        VALUES
        (
            :name,
            :category,
            :url,
            :github_repo
        )
    ");

    $stmt->execute([
        'name' => $name,
        'category' => $category,
        'url' => $url,
        'github_repo' => $githubRepo
    ]);
}

public function delete(int $id): void
{
    $stmt = $this->db->prepare(
        "DELETE FROM resources WHERE id = :id"
    );

    $stmt->execute([
        'id' => $id
    ]);
}

}