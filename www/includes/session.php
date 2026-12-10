<?php

declare(strict_types=1);
// session_status() возвращает одно из трех:
// PHP_SESSION_NONE – не запущена
// PHP_SESSION_DISABLED – сессии отключены в самом PHP
// PHP_SESSION_ACTIVE – уже работает
// PHPSESSID – идентификатор сессии Cookie

// Если не запущена, то запусти
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1'); // Проверка на PHPSESSID – чужой выбрасывается
    ini_set('session.cookie_httponly', '1'); // document. cookie заменяется пустой строкой
    session_start(); // Запуск сессии
}


