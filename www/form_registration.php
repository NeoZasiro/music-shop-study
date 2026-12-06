<?php

declare(strict_types=1);

$old = [];

require __DIR__ . "/includes/header.php";
?>

<section class="container auth-page">
    <h1>Регистрация</h1>
    <?php
    require __DIR__ . "/includes/registration_fields.php";
    ?>
</section>


<?php
require __DIR__ . "/includes/footer.php";
?>
