<?php

require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../src/Database/Database.php';
require_once __DIR__ . '/../src/Repositories/ResourceRepository.php';
require_once __DIR__ . '/../src/Controllers/ResourceController.php';

$loader = new \Twig\Loader\FilesystemLoader(
    __DIR__ . '/../templates'
);

$twig = new \Twig\Environment($loader);

$controller = new ResourceController();

$page = $_GET['page'] ?? 'list';

if ($page === 'delete') {

    $controller->delete(
        (int) $_GET['id']
    );

    header('Location: /');
    exit;
}

if ($page === 'create') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $controller->create(
            $_POST['name'],
            $_POST['category'],
            $_POST['url'],
            $_POST['github_repo'] ?: null
        );

        header('Location: /');
        exit;
    }

    echo $twig->render(
        'create.twig'
    );

    exit;
}

echo $twig->render(
    'resources.twig',
    [
        'resources' => $controller->index()
    ]
);