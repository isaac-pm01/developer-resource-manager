<?php

require_once __DIR__ . '/../Repositories/ResourceRepository.php';

class ResourceController
{
    private ResourceRepository $repository;

    public function __construct()
    {
        $this->repository = new ResourceRepository();
    }

    public function index(): array
    {
        return $this->repository->getAll();
    }

    public function create(
    string $name,
    string $category,
    string $url,
    ?string $githubRepo = null
): void
{
    $this->repository->create(
        $name,
        $category,
        $url,
        $githubRepo
    );
}

public function delete(int $id): void
{
    $this->repository->delete($id);
}

}