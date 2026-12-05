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
<?php
$errors = [];
$data = [];
$fields = ['email', 'surname', 'name', 'phone', 'birthday', 'address'];

foreach ($fields as $field) {
    $data[$field] = trim((string)($_POST[$field] ?? ''));
}


$password = (string)($_POST['password'] ?? '');
$confirm_password = (string)($_POST['confirm_password'] ?? '');
$consent = isset($_POST['consent']);

if ($)

?>



<?php require __DIR__ . "/includes/footer.php"; ?>