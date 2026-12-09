<?php

/**
 * Подключение к PostgreSQL через PDO.
 * Создаёт переменную $pdo для остальных файлов.
 */

declare(strict_types=1);

$config = require __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        $config['db']['dsn'],
        $config['db']['user'],
        $config['db']['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    $pdo->exec("SET client_encoding = 'UTF-8'");
} catch(PDOException $e) {
    http_response_code(500);
    exit("Не удалось подключиться к базе данных: " . $e->getMessage());
}
