<?php
declare(strict_types=1);

$studentName = 'Исламов Е.Р.';
$groupName = '241-353';
$labNumber = 'Лабораторная работа 3';
$pageTitle = $studentName . ' | ' . $groupName . ' | ' . $labNumber;

// Храним строку результата в GET-параметре store
$store = $_GET['store'] ?? '';

// Храним число нажатий в GET-параметре count
$count = isset($_GET['count']) ? (int)$_GET['count'] : 0;

// Если нажата какая-то кнопка
if (isset($_GET['key'])) {
    $key = (string)$_GET['key'];

    // Любая кнопка увеличивает счетчик нажатий
    $count++;

    if ($key === 'reset') {
        $store = '';
    } else {
        // По условию, если вручную передать любое значение key,
        // оно тоже добавится в окно результата
        $store .= $key;
    }
}

// Функция для безопасного вывода
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Формирование ссылки кнопки
function buildKeyLink(string $key, string $store, int $count): string
{
    return '?key=' . urlencode($key) . '&store=' . urlencode($store) . '&count=' . $count;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <img src="logo.png" alt="Логотип университета" class="logo">
        <div class="header-text">
            <div><?= h($studentName) ?></div>
            <div><?= h($groupName) ?></div>
            <div><?= h($labNumber) ?></div>
        </div>
    </div>
</header>

<main class="main-content">
    <section class="card">
        <h1>Виртуальная клавиатура</h1>

        <div class="result-window"><?= h($store) ?></div>

        <div class="keyboard">
            <a class="key" href="<?= h(buildKeyLink('1', $store, $count)) ?>">1</a>
            <a class="key" href="<?= h(buildKeyLink('2', $store, $count)) ?>">2</a>
            <a class="key" href="<?= h(buildKeyLink('3', $store, $count)) ?>">3</a>
            <a class="key" href="<?= h(buildKeyLink('4', $store, $count)) ?>">4</a>
            <a class="key" href="<?= h(buildKeyLink('5', $store, $count)) ?>">5</a>

            <a class="key" href="<?= h(buildKeyLink('6', $store, $count)) ?>">6</a>
            <a class="key" href="<?= h(buildKeyLink('7', $store, $count)) ?>">7</a>
            <a class="key" href="<?= h(buildKeyLink('8', $store, $count)) ?>">8</a>
            <a class="key" href="<?= h(buildKeyLink('9', $store, $count)) ?>">9</a>
            <a class="key" href="<?= h(buildKeyLink('0', $store, $count)) ?>">0</a>
        </div>

        <div class="reset-wrapper">
            <a class="reset-btn" href="<?= h(buildKeyLink('reset', $store, $count)) ?>">СБРОС</a>
        </div>
    </section>
</main>

<footer class="site-footer">
    Общее число нажатий кнопок: <?= $count ?>
</footer>
</body>
</html>