<?php

declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_registration.php');
    exit;
}

?>

<?php require __DIR__ . "/includes/header.php"; ?>

<section class="container auth-page">
    <h1>Проверка данных</h1>

    <pre><?php print_r($_POST); ?></pre>
</section>

<?php require __DIR__ . "/includes/footer.php"; ?>