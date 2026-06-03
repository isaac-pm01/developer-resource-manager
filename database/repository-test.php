<?php

require_once __DIR__ . '/../src/Database/Database.php';
require_once __DIR__ . '/../src/Repositories/ResourceRepository.php';

$repo = new ResourceRepository();

$repo->create(
    'PHP Documentation',
    'Documentation',
    'https://www.php.net'
);

print_r(
    $repo->getAll()
);