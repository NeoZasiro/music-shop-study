<?php

declare(strict_types=1);
require __DIR__ . "/includes/header.php";
?>

<section class="container auth-page">
    <h1>Регистрация</h1>
    <form class="form" method="post" action="registration.php">
        <div class="form-field">
            <label for="email">
                E-mail
                <span class="required-mark">*</span>
            </label>

            <input
                type="email"
                id="email"
                value=""
                placeholder="Введите e-mail"
                autocomplete="email"
                maxlength="50"
                required>
        </div>

        <div class="form-field">
            <label for="password">
                Пароль
                <span class="required-mark">*</span>
            </label>

            <input
                type="password"
                id="password"
                value=""
                placeholder="Введите пароль"
                autocomplete="new-password"
                minlength="6"
                maxlength="72"
                required>
            <p class="form-hint">Не короче 6 символов</p>

        </div>

        <div class="form-field">
            <label for="confirm_password">
                Подтверждение пароля
                <span class="required-mark">*</span>
            </label>
            <input 
               type="password"
                id="confirm_password"
                value=""
                placeholder="Подтвердите пароль"
                autocomplete="new-password"
                minlength="6"
                maxlength="72"
                required>
        
        </div>





        <button class="btn" type="submit">Зарегистрироваться</button>
    </form>


</section>

<?php
require __DIR__ . "/includes/footer.php";
?>