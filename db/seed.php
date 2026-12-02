<?php
/**
 * Наполнение БД тестовыми данными.
 * Запуск: C:\Tools\php83\php.exe C:\Projects\music-shop\db\seed.php
 *
 * Скрипт можно запускать повторно: он очищает таблицы и заново
 * создаёт пользователей, товары и заказы. Пароли хранятся в виде хеша.
 */
declare(strict_types=1);

$config = require __DIR__ . '/../www/includes/config.php';

$pdo = new PDO(
    $config['db']['dsn'],
    $config['db']['user'],
    $config['db']['password'],
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);
$pdo->exec("SET client_encoding = 'UTF8'");

// Пользователи: id, роль, логин, пароль, фамилия, имя, телефон, email, адрес, дата рождения
$users = [
    [1, 'owner',  'owner@shop.local',  'owner123',  'Орлов',    'Олег',   '+7 (921) 111-11-11', 'owner@shop.local',  null, '1980-05-12'],
    [2, 'seller', 'seller@shop.local', 'seller123', 'Смирнова', 'Анна',   '+7 (921) 222-22-22', 'seller@shop.local', null, '1992-03-08'],
    [3, 'buyer',  'buyer@shop.local',  'buyer123',  'Иванов',   'Пётр',   '+7 (921) 333-33-33', 'buyer@shop.local',  'Санкт-Петербург, Невский пр., 10', '1995-07-21'],
    [4, 'buyer',  'buyer2@shop.local', 'buyer123',  'Петрова',  'Мария',  '+7 (921) 444-44-44', 'buyer2@shop.local', 'Санкт-Петербург, ул. Садовая, 25', '1998-11-02'],
    [5, 'buyer',  'buyer3@shop.local', 'buyer123',  'Сидоров',  'Алексей','+7 (921) 555-55-55', 'buyer3@shop.local', 'Санкт-Петербург, Лиговский пр., 7', '1990-01-30'],
];

// Категории: id, название
$categories = [
    [1, 'Струнные'],
    [2, 'Клавишные'],
    [3, 'Духовые'],
    [4, 'Ударные'],
    [5, 'Электронные'],
];

// Товары: id, категория, название, картинка, краткое описание, полное описание,
// закупка, продажа, дата поставки, остаток, активен
$products = [
    [1, 1, 'Акустическая гитара Yamaha F310', 'guitar.svg',
        'Классическая акустика для начинающих и любителей.',
        'Шестиструнная акустическая гитара с верхней декой из ели, удобным грифом и ярким сбалансированным звуком. Подходит для обучения, домашнего музицирования и выступлений.',
        12000, 18990, '2026-09-15', 8, true],
    [2, 2, 'Цифровое пиано Casio CDP-S110', 'piano.svg',
        'Компактное пианино с молоточковой механикой.',
        'Цифровое пиано с 88 клавишами, молоточковой механикой и встроенными тембрами. Занимает мало места, поддерживает наушники и подходит для занятий дома и в музыкальной школе.',
        38000, 52990, '2026-09-28', 4, true],
    [3, 3, 'Саксофон альт Jupiter JAS500', 'saxophone.svg',
        'Учебный альт-саксофон с чистым звучанием.',
        'Альт-саксофон для учеников и студентов: устойчивый строй, удобная механика, прочный корпус. Комплектуется футляром и мундштуком.',
        55000, 74990, '2026-10-05', 2, true],
    [4, 4, 'Ударная установка Pearl Roadshow', 'drums.svg',
        'Полный комплект для репетиций и выступлений.',
        'Акустическая ударная установка из пяти элементов: бочка, малый барабан, два тома и стойка. Подходит для рок- и поп-музыки, репетиций и концертов.',
        42000, 58990, '2026-10-12', 3, true],
    [5, 1, 'Скрипка Stagg VN-4/4', 'violin.svg',
        'Скрипка 4/4 для ученика музыкальной школы.',
        'Скрипка полного размера с корпусом из клёна и ели, смычком и футляром. Ровный звук и удобная настройка для начинающих исполнителей.',
        9000, 14990, '2026-10-20', 6, true],
    [6, 5, 'Синтезатор Roland E-X50', 'synth.svg',
        'Синтезатор с автоаккомпанементом и Bluetooth.',
        'Цифровой синтезатор с 61 клавишей, большим набором тембров и стилей, автоаккомпанементом и беспроводным подключением. Универсальный инструмент для сцены и дома.',
        30000, 44990, '2026-11-01', 5, true],
];

// Заказы: id, покупатель, продавец, доставка, адрес, статус, создан, оплачен
$orders = [
    [1, 3, 2, 'delivery', 'Санкт-Петербург, Невский пр., 10', 'оплачен',  '2026-11-05 10:15:00+03', '2026-11-05 12:00:00+03'],
    [2, 4, 2, 'pickup',   null,                                'оплачен',  '2026-11-12 14:30:00+03', '2026-11-12 16:00:00+03'],
    [3, 3, 2, 'delivery', 'Санкт-Петербург, Невский пр., 10', 'оплачен',  '2026-11-18 09:00:00+03', '2026-11-18 11:00:00+03'],
    [4, 5, 2, 'pickup',   null,                                'оплачен',  '2026-11-25 18:40:00+03', '2026-11-26 10:00:00+03'],
    [5, 3, null, 'delivery', 'Санкт-Петербург, Невский пр., 10', 'оформлен', '2026-12-01 12:00:00+03', null],
    [6, 4, null, 'pickup',   null,                                'оформлен', '2026-12-02 09:30:00+03', null],
];

// Позиции заказа: id заказа, id товара, количество, цена продажи, цена закупки
$orderItems = [
    [1, 1, 1, 18990, 12000],
    [1, 5, 2, 14990, 9000],
    [2, 2, 1, 52990, 38000],
    [2, 6, 1, 44990, 30000],
    [3, 3, 1, 74990, 55000],
    [3, 4, 1, 58990, 42000],
    [4, 1, 2, 18990, 12000],
    [4, 2, 1, 52990, 38000],
    [5, 6, 1, 44990, 30000],
    [6, 5, 1, 14990, 9000],
];

try {
    $pdo->beginTransaction();

    $pdo->exec('TRUNCATE order_items, orders, products, categories, users RESTART IDENTITY CASCADE');

    $stmt = $pdo->prepare(
        'INSERT INTO users
         (id_user, role, login, password_hash, surname, name, phone, email, address, birthday)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($users as $u) {
        $stmt->execute([
            $u[0], $u[1], $u[2], password_hash($u[3], PASSWORD_DEFAULT),
            $u[4], $u[5], $u[6], $u[7], $u[8], $u[9],
        ]);
    }

    $stmt = $pdo->prepare('INSERT INTO categories (id_category, category_name) VALUES (?, ?)');
    foreach ($categories as $c) {
        $stmt->execute($c);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO products
         (id_product, id_category, title, image, description_short, description_full,
          purchase_price, sale_price, supply_date, stock_qty, is_active)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($products as $p) {
        $stmt->execute($p);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO orders
         (id_order, id_buyer, id_seller, delivery_method, delivery_address, status, created_at, paid_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($orders as $o) {
        $stmt->execute($o);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO order_items
         (id_order, id_product, quantity, unit_price, unit_purchase_price)
         VALUES (?, ?, ?, ?, ?)'
    );
    foreach ($orderItems as $i) {
        $stmt->execute($i);
    }

    // После вставки с явными id нужно сдвинуть счётчики IDENTITY,
    // иначе следующая вставка из приложения получит конфликт.
    foreach (['users' => 'id_user', 'categories' => 'id_category', 'products' => 'id_product',
              'orders' => 'id_order', 'order_items' => 'id_order_item'] as $table => $column) {
        $pdo->query(
            "SELECT setval(pg_get_serial_sequence('$table', '$column'),
                           COALESCE((SELECT MAX($column) FROM $table), 1))"
        );
    }

    $pdo->commit();

    $counts = $pdo->query(
        'SELECT
            (SELECT COUNT(*) FROM users)       AS users,
            (SELECT COUNT(*) FROM categories)  AS categories,
            (SELECT COUNT(*) FROM products)    AS products,
            (SELECT COUNT(*) FROM orders)      AS orders,
            (SELECT COUNT(*) FROM order_items) AS order_items'
    )->fetch();

    echo "Готово. Записей в БД:\n";
    foreach ($counts as $name => $count) {
        echo "  $name: $count\n";
    }

    $profit = $pdo->query(
        "SELECT COALESCE(SUM((oi.unit_price - oi.unit_purchase_price) * oi.quantity), 0)
         FROM order_items oi
         JOIN orders o ON o.id_order = oi.id_order
         WHERE o.status = 'оплачен'"
    )->fetchColumn();
    echo "  прибыль по оплаченным заказам: " . number_format((float) $profit, 2, ',', ' ') . " руб.\n";
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Ошибка: " . $e->getMessage() . "\n");
    exit(1);
}
