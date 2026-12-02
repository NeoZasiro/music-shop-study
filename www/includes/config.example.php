<?php
/**
 * Шаблон конфигурации для нового компьютера.
 * Скопируйте в config.php и укажите свои параметры подключения.
 */
declare(strict_types=1);

return [
    'db' => [
        'dsn'      => 'pgsql:host=127.0.0.1;port=5432;dbname=music_shop_study',
        'user'     => 'shop_user',
        'password' => 'shop_pass',
    ],
    'app' => [
        'name' => 'Мой музыкальный магазин',
    ],
];
