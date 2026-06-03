<?php

require_once __DIR__ . '/../src/Database/Database.php';

$db = Database::connect();

$result = $db->query("
SELECT name
FROM sqlite_master
WHERE type='table'
");

foreach ($result as $row) {
    print_r($row);
}