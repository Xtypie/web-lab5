<?php
require 'db.php';
require 'Registration.php';
$reg = new Registration($pdo);
$filterAge = 18;
$all = $reg->getAll($filterAge);
$total = $reg->getCount();
$filteredCount = $reg->getCountByAge($filterAge);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список регистраций</title>
</head>
<body>
    <h2>Статистика</h2>
    <p>Всего регистраций: <?= $total ?></p>
    <p>Старше 18 лет: <?= $filteredCount ?></p>
    <h2>Сохранённые данные (отфильтрованы: возраст > <?= $filterAge ?>)</h2>
    <ul>
    <?php foreach($all as $row): ?>
        <li><?= htmlspecialchars($row['name']) ?>, <?= $row['age'] ?> лет, курс: <?= htmlspecialchars($row['course']) ?>, сертификат: <?= $row['need_certificate'] ? 'Да' : 'Нет' ?>, оплата: <?= htmlspecialchars($row['payment_method']) ?>, дата: <?= $row['created_at'] ?></li>
    <?php endforeach; ?>
    </ul>
    <a href="form.html">Заполнить форму</a>
</body>
</html>