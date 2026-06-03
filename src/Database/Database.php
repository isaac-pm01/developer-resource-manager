<?php

class Database
{
    public static function connect(): PDO
    {
        $pdo = new PDO(
            'sqlite:' . __DIR__ . '/../../database/resources.sqlite'
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        return $pdo;
    }
}