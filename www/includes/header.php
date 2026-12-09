<?php

declare(strict_types=1);

require_once __DIR__ . '/session.php';
?>
<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой музыкальный магазин</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>
    <header class="site-header">
        <!-- верхняя шапка -->
        <div class="header-top">
            <div class="container header-top-inner">
                <span>Санкт-Петербург, Невский пр., 10</span>

                <div class="header-top-link">
                    <a href="tel:+78120000000"> +7 (911) 190-87-18</a>
                    <span class="header-top-span">Пн-Пт: 10:00-20:00</span>
                </div>

            </div>
        </div>

        <!-- следующий основной ряд шапки -->
        <div class="container header-inner">
            <a class="logo" href="index.php">Мир музыки</a>

            <nav class="main-nav">
                <a href="#">Каталог</a>
                <a href="#">О компании</a>
                <a href="#">Контакты</a>
            </nav>

            <div class="auth">

                <?php if (isset($_SESSION['user_id'])): ?>

                    <?php if (($_SESSION['role'] ?? '') === 'buyer'): ?>

                        <a class="link" href="buyer.php">Кабинет</a>
                    <?php elseif (($_SESSION['role'] ?? '') === 'seller'): ?>
                        
                        <a class="link" href="seller.php">Кабинет</a>

                    <?php endif; ?>

                    <a class="link" href="logout.php">Выход</a>
                <?php else: ?>

                    <a class="link" href="login.php">Вход</a>
                    <a class="link" href="form_registration.php">Регистрация</a>

                <?php endif; ?>

            </div>

        </div>

    </header>
    <main>