<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/session.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/includes/db.php';

$stmt = $pdo->prepare(
    'SELECT id_user, role, name, email
    FROM users
    WHERE id_user = :id'
);

$stmt->execute(['id' => (int) $_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

$_SESSION['role'] = $user['role'];

if ($user['role'] !== 'seller') {
    http_response_code(403);
    exit('Нет доступа');
}

require __DIR__ . '/includes/header.php';
?>

<section class="container">
    <h1>Личный кабинет продавца</h1>

    <p>Здравствуйте,
        <?php echo htmlspecialchars(
            $user['name'],
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </p>
    <p>Сегодня: <?php echo date('d.m.Y') ?></p>

    <p>E-mail: <?php echo htmlspecialchars(
        $user['email'] ?? '',
        ENT_QUOTES,
        'UTF-8'
    ) ?></p>

    <p>
        Временный текст кабинета продавца.
        Управление товарами и заказами появится в работе № 5.
    </p>
    <p>
        <a class="btn" href="logout.php">Выйти</a>
    </p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
