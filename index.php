<?php
declare(strict_types=1);

$studentName = 'Исламов Е.Р.';
$groupName = '241-353';
$labNumber = 'Лабораторная работа 4';
$pageTitle = $studentName . ' | ' . $groupName . ' | ' . $labNumber;

// Число колонок таблиц
$columnsCount = 4;

// Массив минимум из 10 структур таблиц
$structures = [
    'A1*B1*C1#A2*B2*C2#A3*B3*C3',
    'Иван*20*Москва#Анна*19*Казань#Олег*21*Тула',
    'Товар*Цена*Количество#Хлеб*50*2#Молоко*80*1#Сыр*300*1',
    'Январь*100#Февраль*120#Март*140#Апрель*160',
    'PHP*HTML*CSS*JS#Функции*Теги*Стили*Скрипты',
    '1*2*3*4#5*6#7*8*9*10*11',
    'Строка1##Строка3*Ячейка2',
    '',
    'Клетка1*Клетка2*Клетка3*Клетка4*Клетка5',
    '#',
    'Город*Страна#Париж*Франция#Рим*Италия#Берлин*Германия',
];

// Безопасный вывод
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Формирование HTML-кода одной строки таблицы
function getTR(string $data, int $columnsCount): string
{
    if ($columnsCount <= 0) {
        return '';
    }

    $cells = explode('*', $data);

    // Если строка пустая или в ней нет ни одной непустой ячейки — строку не выводим
    $hasNonEmptyCell = false;
    foreach ($cells as $cell) {
        if ($cell !== '') {
            $hasNonEmptyCell = true;
            break;
        }
    }

    if (!$hasNonEmptyCell) {
        return '';
    }

    // Делаем ровно нужное число колонок
    if (count($cells) < $columnsCount) {
        while (count($cells) < $columnsCount) {
            $cells[] = '';
        }
    } elseif (count($cells) > $columnsCount) {
        $cells = array_slice($cells, 0, $columnsCount);
    }

    $result = '<tr>';
    foreach ($cells as $cell) {
        $result .= '<td>' . h($cell) . '</td>';
    }
    $result .= '</tr>';

    return $result;
}

// Вывод всей таблицы
function outTable(string $structure, int $columnsCount): void
{
    if ($columnsCount <= 0) {
        echo '<p class="message error">Неправильное число колонок</p>';
        return;
    }

    if ($structure === '') {
        echo '<p class="message error">В таблице нет строк</p>';
        return;
    }

    $rows = explode('#', $structure);

    if (count($rows) === 0) {
        echo '<p class="message error">В таблице нет строк</p>';
        return;
    }

    $tableRowsHtml = '';
    foreach ($rows as $row) {
        $tableRowsHtml .= getTR($row, $columnsCount);
    }

    if ($tableRowsHtml === '') {
        echo '<p class="message error">В таблице нет строк с ячейками</p>';
        return;
    }

    echo '<table class="data-table">';
    echo $tableRowsHtml;
    echo '</table>';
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
        <h1>Вывод таблиц с помощью пользовательских функций</h1>

        <div class="info-block">
            <p><strong>Число колонок:</strong> <?= $columnsCount ?></p>
            <p><strong>Количество структур:</strong> <?= count($structures) ?></p>
        </div>

        <?php foreach ($structures as $index => $structure): ?>
            <section class="table-section">
                <h2>Таблица №<?= $index + 1 ?></h2>
                <div class="structure-view">
                    <strong>Структура:</strong>
                    <code><?= h($structure) ?></code>
                </div>
                <?php outTable($structure, $columnsCount); ?>
            </section>
        <?php endforeach; ?>
    </section>
</main>

<footer class="site-footer">
    ЛР 4 | Пользовательские функции и вывод таблиц
</footer>
</body>
</html>