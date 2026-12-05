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
                name="password"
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
                name="confirm_password"
                placeholder="Подтвердите пароль"
                autocomplete="new-password"
                minlength="6"
                maxlength="72"
                required>

        </div>
        <fieldset class="form-group">
            <legend>Личные данные</legend>
            <div class="form-field">

                <label for="name">
                    Имя
                    <span class=required-mark>*</span>

                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Введите имя"
                    autocomplete="name"
                    maxlength="50"
                    required>
            </div>

            <div class="form-field">
                <label for="surname">
                    Фамилия
                    <span class="required-mark">*</span>
                </label>
                <input
                    type="text"
                    id="surname"
                    name="surname"
                    placeholder="Введите фамилию"
                    autocomplete="surname"
                    maxlength="50"
                    required>
            </div>


            <div class="form-field">
                <label for="phone">
                    Телефон
                    <span class="required-mark">*</span>
                </label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Введите номер телефона"
                    autocomplete="phone"
                    maxlength="15"
                    required>
            </div>

            <div class="form-field">
                <label for="birthday">
                    Дата рождения
                    <span class="required-mark">*</span>
                </label>
                <input
                    type="date"
                    id="birthday"
                    name="birthday"
                    placeholder="Введите дату рождения"
                    autocomplete="birthday"
                    required>
            </div>
        </fieldset>

         <div class="form-field">

                <label>Адрес</label>
                <input
                    type="text"
                    id="address"
                    name="address"
                    placeholder="Введите адрес"
                    autocomplete="street-address"
                    maxlength="255">
                <p class="form-hint">Необязательно. Можно добавить позже</p>

            </div>
            

        <label class="form-consent">
            <input type="checkbox" id="consent" name="consent" value="1" required>
            <span>Согласен на обработку персональных данных</span>
        </label>



        <div class="form-actions">
            <button class="btn" type="submit">Зарегистрироваться</button>
        </div>

    </form>


</section>

<?php
require __DIR__ . "/includes/footer.php";
?>