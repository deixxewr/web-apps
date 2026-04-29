<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Moscow');

$studentName = 'Исламов Е.Р.';
$groupName = '241-353';
$labNumber = 'Лабораторная работа 6';
$pageTitle = $studentName . ' | ' . $groupName . ' | ' . $labNumber;

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function randomFloatString(): string
{
    return number_format(mt_rand(0, 10000) / 100, 2, '.', '');
}

function parseNumber(string $value): float
{
    $normalized = str_replace(',', '.', trim($value));
    return (float)$normalized;
}

function formatNumber(float $value): string
{
    return number_format(round($value, 2), 2, '.', '');
}

function getTaskTitle(string $task): string
{
    $titles = [
        'triangle_area' => 'Площадь треугольника',
        'triangle_perimeter' => 'Периметр треугольника',
        'parallelepiped_volume' => 'Объем параллелепипеда',
        'mean' => 'Среднее арифметическое',
        'max' => 'Максимум из трех чисел',
        'min' => 'Минимум из трех чисел',
    ];

    return $titles[$task] ?? 'Неизвестная задача';
}

function solveTask(string $task, float $a, float $b, float $c): float
{
    switch ($task) {
        case 'triangle_area':
            $p = ($a + $b + $c) / 2;
            $area = $p * ($p - $a) * ($p - $b) * ($p - $c);
            if ($area < 0) {
                return 0.0;
            }
            return round(sqrt($area), 2);

        case 'triangle_perimeter':
            return round($a + $b + $c, 2);

        case 'parallelepiped_volume':
            return round($a * $b * $c, 2);

        case 'mean':
            return round(($a + $b + $c) / 3, 2);

        case 'max':
            return round(max($a, $b, $c), 2);

        case 'min':
            return round(min($a, $b, $c), 2);

        default:
            return 0.0;
    }
}

$isSubmitted = isset($_POST['A']);

$fio = $_GET['F'] ?? '';
$group = $_GET['G'] ?? '';
$about = '';
$aValue = randomFloatString();
$bValue = randomFloatString();
$cValue = randomFloatString();
$userAnswer = '';
$email = '';
$task = 'mean';
$viewMode = 'browser';
$sendMailChecked = false;

if ($isSubmitted) {
    $fio = trim((string)($_POST['FIO'] ?? ''));
    $group = trim((string)($_POST['GROUP'] ?? ''));
    $about = trim((string)($_POST['ABOUT'] ?? ''));
    $aValue = (string)($_POST['A'] ?? '0');
    $bValue = (string)($_POST['B'] ?? '0');
    $cValue = (string)($_POST['C'] ?? '0');
    $userAnswer = trim((string)($_POST['result'] ?? ''));
    $email = trim((string)($_POST['MAIL'] ?? ''));
    $task = (string)($_POST['TASK'] ?? 'mean');
    $viewMode = (string)($_POST['VIEW_MODE'] ?? 'browser');
    $sendMailChecked = array_key_exists('send_mail', $_POST);

    $a = parseNumber($aValue);
    $b = parseNumber($bValue);
    $c = parseNumber($cValue);

    $programResult = solveTask($task, $a, $b, $c);

    $report = '';
    $report .= 'ФИО: ' . h($fio) . '<br>';
    $report .= 'Группа: ' . h($group) . '<br>';

    if ($about !== '') {
        $report .= 'Немного о себе: ' . nl2br(h($about)) . '<br>';
    }

    $report .= 'Тип задачи: ' . h(getTaskTitle($task)) . '<br>';
    $report .= 'Входные данные: A = ' . h($aValue) . ', B = ' . h($bValue) . ', C = ' . h($cValue) . '<br>';

    if ($userAnswer === '') {
        $report .= 'Предполагаемый результат: Задача самостоятельно решена не была<br>';
        $isPassed = false;
    } else {
        $report .= 'Предполагаемый результат: ' . h($userAnswer) . '<br>';
        $userAnswerFloat = parseNumber($userAnswer);
        $isPassed = abs($userAnswerFloat - $programResult) < 0.0001;
    }

    $report .= 'Результат, вычисленный программой: ' . formatNumber($programResult) . '<br>';
    $report .= $isPassed
        ? '<strong>Тест пройден</strong><br>'
        : '<strong>Ошибка: тест не пройден</strong><br>';

    $mailMessage = strip_tags(str_replace('<br>', "\r\n", $report));

    if ($sendMailChecked && $email !== '') {
        @mail(
            $email,
            'Результат тестирования',
            $mailMessage,
            "From: auto@example.com\r\nContent-Type: text/plain; charset=utf-8\r\n"
        );
    }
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

<main class="main-content <?= $isSubmitted && $viewMode === 'print' ? 'print-mode' : '' ?>">
    <section class="card">
        <?php if ($isSubmitted): ?>
            <h1>Результаты теста</h1>

            <div class="report-block">
                <?= $report ?>
            </div>

            <?php if ($sendMailChecked && $email !== ''): ?>
                <p class="mail-info">
                    Результаты теста были автоматически отправлены на e-mail <?= h($email) ?>
                </p>
            <?php endif; ?>

            <?php if ($viewMode === 'browser'): ?>
                <a class="retry-button" href="index.php">Повторить тест</a>
            <?php endif; ?>

        <?php else: ?>
            <h1>Тест математических знаний</h1>

            <form method="post" action="" class="test-form">
                <div class="form-row">
                    <label for="fio">ФИО</label>
                    <input type="text" id="fio" name="FIO" value="<?= h($fio) ?>" required>
                </div>

                <div class="form-row">
                    <label for="group">Номер группы</label>
                    <input type="text" id="group" name="GROUP" value="<?= h($group) ?>" required>
                </div>

                <div class="form-row">
                    <label for="a">Значение A</label>
                    <input type="text" id="a" name="A" value="<?= h($aValue) ?>" required>
                </div>

                <div class="form-row">
                    <label for="b">Значение B</label>
                    <input type="text" id="b" name="B" value="<?= h($bValue) ?>" required>
                </div>

                <div class="form-row">
                    <label for="c">Значение C</label>
                    <input type="text" id="c" name="C" value="<?= h($cValue) ?>" required>
                </div>

                <div class="form-row">
                    <label for="task">Тип задачи</label>
                    <select id="task" name="TASK">
                        <option value="triangle_area">Площадь треугольника</option>
                        <option value="triangle_perimeter">Периметр треугольника</option>
                        <option value="parallelepiped_volume">Объем параллелепипеда</option>
                        <option value="mean" selected>Среднее арифметическое</option>
                        <option value="max">Максимум из трех чисел</option>
                        <option value="min">Минимум из трех чисел</option>
                    </select>
                </div>

                <div class="form-row">
                    <label for="answer">Ваш ответ</label>
                    <input type="text" id="answer" name="result" value="">
                </div>

                <div class="form-row textarea-row">
                    <label for="about">Немного о себе</label>
                    <textarea id="about" name="ABOUT" rows="5"></textarea>
                </div>

                <div class="form-row checkbox-row">
                    <label for="send_mail">Отправить результат теста по e-mail</label>
                    <input
                        type="checkbox"
                        id="send_mail"
                        name="send_mail"
                        onclick="document.getElementById('mail_block').style.display = this.checked ? 'flex' : 'none';"
                    >
                </div>

                <div class="form-row" id="mail_block" style="display:none;">
                    <label for="mail">Ваш e-mail</label>
                    <input type="email" id="mail" name="MAIL" value="">
                </div>

                <div class="form-row">
                    <label for="view_mode">Версия</label>
                    <select id="view_mode" name="VIEW_MODE">
                        <option value="browser">Версия для просмотра в браузере</option>
                        <option value="print">Версия для печати</option>
                    </select>
                </div>

                <div class="form-row button-row">
                    <label></label>
                    <button type="submit">Проверить</button>
                </div>
            </form>
        <?php endif; ?>
    </section>
</main>

<footer class="site-footer">
    ЛР 6 | Формы и обработка данных
</footer>
</body>
</html>