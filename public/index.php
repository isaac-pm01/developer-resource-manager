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

echo $twig->render(
    'resources.twig',
    [
        'resources' => $controller->index()
    ]
);