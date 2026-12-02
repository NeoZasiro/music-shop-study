<?php
/**
 * Первая страница учебного проекта.
 * Это только заготовка: дальше ты заменишь её своей главной страницей.
 */
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Мой учебный магазин</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f6f4ef;
            color: #211d2b;
            font-family: "Segoe UI", Arial, sans-serif;
        }
        .card {
            width: min(640px, calc(100% - 40px));
            padding: 40px;
            border: 1px solid #e6e1d8;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 12px 32px rgba(33, 29, 43, 0.08);
        }
        h1 { margin-top: 0; }
        code {
            padding: 2px 6px;
            border-radius: 6px;
            background: #f1eafe;
        }
        a { color: #5b21b6; }
    </style>
</head>
<body>
    <main class="card">
        <h1>Мой музыкальный магазин</h1>
        <p>
            Это мой учебный проект. Сервер работает на
            <code>127.0.0.1:8001</code>.
        </p>
        <p>
            Эталон для сравнения — <a href="http://127.0.0.1:8000">127.0.0.1:8000</a>.
        </p>
        <p>
            <strong>Следующий шаг:</strong> заменить этот текст на свою главную
            страницу и сделать первый коммит.
        </p>
    </main>
</body>
</html>
