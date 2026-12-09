<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/session.php';

// Проверка: пользователь уже вошел или нет
if (isset($_SESSION['user_id'])) {
    // Верни $_SESSION['role'], если ключ существует и не null. Иначе верни пустую строку.
    // $redirect = условие ? значение_если_да (true): значение_если_нет (false);
    $redirect = ($_SESSION['role'] ?? '') === 'buyer' ? 'buyer.php' : 'index.php';
    header('Location: ' . $redirect);
    exit;
}

require __DIR__ . '/includes/db.php';

$email = '';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = "Введите e-mail и пароль";
    } else {
        $stmt = $pdo->prepare(
            'SELECT id_user, role, password_hash
            FROM users
            WHERE email = :email OR login = :login
            LIMIT 1'

        );

        $stmt->execute([
            'email' => $email,
            'login' => $email
        ]);

        $user = $stmt->fetch();

        if (
            $user && $user['password_hash'] !== null &&
            password_verify($password, $user['password_hash'])
        ) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$user['id_user'];
            $_SESSION['role'] = $user['role'];

            $redirect = $user['role'] === 'buyer' ? 'buyer.php' : 'index.php';
            header('Location: ' . $redirect);
            exit;
        }

        $error = 'Неверный e-mail или пароль';
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="container auth-page">
    <h1>Вход</h1>

    <?php if ($error !== null): ?>
        <div class="form-errors" role="alert">
            <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php endif; ?>

    <form class="form" method="post" action="login.php">
        <div class="form-field">
            <label for="email">E-mail</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                autocomplete="username"
                required>
        </div>


        <div class="form-field">
            <label for="password">Пароль</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Войти</button>
        </div>
        <p class="form-hint">
            Нет аккаунта? <a href="form_registration.php">Зарегистрироваться</a>
        </p>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

