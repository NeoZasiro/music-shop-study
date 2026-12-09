<?php

declare(strict_types=1);
// 1.POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_registration.php');
    exit;
}
// 2.Сбор значений
$errors = [];
$data = [];
$success = false;

$fields = ['email', 'surname', 'name', 'phone', 'birthday', 'address'];

foreach ($fields as $field) {
    $data[$field] = trim((string)($_POST[$field] ?? ''));
}

$data['email'] = mb_strtolower($data['email']);

$password = (string)($_POST['password'] ?? '');
$confirm_password = (string)($_POST['confirm_password'] ?? '');
$consent = isset($_POST['consent']);

// 3. Проверки
// Фильтрация электронной почты
if ($data['email'] === '') {
    $errors[] = 'Введите E-mail';
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'E-mail указан неверно';
} elseif (mb_strlen($data['email']) > 50) {
    $errors[] = 'E-mail не должен превышать 50 символов';
}

// Фильтрация пароля
if ($password === '') {
    $errors[] = 'Введите пароль';
} elseif (strlen($password) > 72) {
    $errors[] = 'Пароль не должен превышать 72 символов';
} elseif (strlen($password) < 6) {
    $errors[] = 'Пароль не должен быть короче 6 символов';
}

if ($confirm_password === '') {
    $errors[] = 'Подтвердите пароль';
} elseif ($password !== $confirm_password) {
    $errors[] = 'Пароли не совпадают';
}


// Регулярное выражение
// /../ - границы
// /u - UTF-8
// ^ - начало строки
// \- - дефис
// \s - пробел
// [А-Яа-яЁёA-Za-z\-\s]{2,50} - 2-50 символов, только буквы, дефисы и пробелы
// $ - конец строки

// Проверка фамилии и имени
$re = "/^[А-Яа-яЁёA-Za-z\-\s]{2,50}$/u";

if ($data['name'] === '') {
    $errors[] = 'Введите имя';
} elseif (!preg_match($re, $data['name'])) {
    $errors[] = 'Имя должно содержать только буквы, дефисы и пробелы';
}

if ($data['surname'] === '') {
    $errors[] = 'Введите фамилию';
} elseif (!preg_match($re, $data['surname'])) {
    $errors[] = 'Фамилия должна содержать только буквы, дефисы и пробелы';
}

// Проверка номера телефона
// \+? - опциональный символ +
// [0-9()\-\s]{10,20} - 10-20 цифр, скобки, дефисы и пробелы
// $ - конец строки

// if ($data['phone'] == '') {
//     $errors[] = 'Введите номер телефона';
// } elseif (!preg_match('/^\+?[0-9()\-\s]{10,20}$/', $data['phone'])) {
//     $erross[] = 'Телефон указан неверно. Пример: + 7 (921) 111-11-11';
// }

if ($data['phone'] === '') {
    $errors[] = 'Введите номер телефона';
} else {
    $digits = (string)preg_replace('/\D/', '', $data['phone']);

    $validChars = preg_match('/^\+?[0-9()\-\s]{10,20}$/', $data['phone']);
    $validDigits = strlen($digits) >= 10 && strlen($digits) <= 15;

    if (!$validChars || !$validDigits) {
        $errors[] = 'Телефон указан неверно. Пример: +7 (921) 111-11-11';
    };
}




// Проверка даты рождения
if ($data['birthday'] === '') {
    $errors[] = 'Введите дату рождения';
} elseif (!preg_match('/^[0-9]{4}\-[0-9]{2}\-[0-9]{2}$/', $data['birthday'])) {
    $errors[] = 'Дата рождения указана неверно';
} else {
    $parts = explode('-', $data['birthday']);

    $year = (int)$parts[0];
    $month = (int)$parts[1];
    $day = (int)$parts[2];

    if (!checkdate($month, $day, $year)) {
        $errors[] = 'Дата рождения указана неверно';
    } elseif ($year < 1900) {
        $errors[] = 'Проверьте дату рождения';
    } elseif ($data['birthday'] > date('Y-m-d')) {
        $errors[] = 'Дата рождения не может быть в будущем';
    }
}

// Проверка галочки на обработку персональных данных и адреса
if (mb_strlen($data['address']) > 255) {
    $errors[] = 'Адрес не должен превышать 255 символов';
}

if (!$consent) {
    $errors[] = 'Необходимо согласие на обработку персональных данных';
}

if ($errors === []) {
    require __DIR__ . '/includes/db.php';
    /*
    Проверяем, есть ли пользователь в базе данных.
    * ---
    * SELECT 1 - вернуть 1
    * FROM users - из таблицы users
    * WHERE email = :email - условие по email
    * OR login = :login - условие по login
    * LIMIT 1 - ограничить результаты до одного
    * ---
    * Если пользователь с помощью SQL-запроса найден, SQL-запрос вернет таблицу с единицей и одной строкой.
    * Если пользователь не найден, SQL-запрос вернет пустую таблицу.
    */
    $query = 'SELECT 1 
              FROM users
              WHERE email = :email OR login = :login 
              LIMIT 1';

    $stmt = $pdo->prepare($query);
    // execute - подставить вместо email и login значения в $data
    $stmt->execute([
        'email' => $data['email'],
        'login' => $data['email']
    ]);
    // fetchColumn - вернет значение из первой строки таблицы
    // false - значит пользователь не найден
    // если пользователь найден, вернёт true
    // Если fetchColumn вернул true, значит не равно false. Значит if работает
    if ($stmt->fetchColumn() !== false) {
        $errors[] = 'Пользователь с таким email уже зарегистрирован';
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $insertQuery = 'INSERT INTO users
        (role, login, password_hash, surname, name, phone, email, address, birthday)
        VALUES 
        (:role, :login, :password_hash, :surname, :name, :phone, :email, :address, :birthday)';
        
        $insertStmt = $pdo->prepare($insertQuery);

        $insertStmt->execute(
            [
                'role' => 'buyer',
                'login' => $data['email'],
                'password_hash' => $passwordHash,
                'surname' => $data['surname'],
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'address' => $data['address'] !== '' ? $data['address'] : null,
                'birthday' => $data['birthday'],

            ]
        );
        $success = true;
    }

    
}

$old = $data;

?>

<?php require __DIR__ . "/includes/header.php"; ?>

<section class="container auth-page">

    <h1>Регистрация</h1>

    <?php if ($success): ?>
        <div class="form-success" role="status">
            <p>Регистрация успешна. Пользователь создан.</p>
            <p>
                E-mail:
                <strong><?php echo htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8') ?></strong>
            </p>
            <p>Вход в личный кабинет появится на следующем шаге.</p>
        </div>
        <p>
            <a class="btn" href="index.php">На главную</a>
        </p>
    <?php else: ?>
        <div class="form-errors" role="alert">
            <p>Исправьте ошибки:</p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php require __DIR__ . '/includes/registration_fields.php'; ?>
    <?php endif; ?>
</section>


<?php require __DIR__ . "/includes/footer.php"; ?>