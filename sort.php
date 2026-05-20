<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Moscow');

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function formatValue($value): string
{
    if (is_float($value)) {
        $text = number_format($value, 6, '.', '');
        $text = rtrim(rtrim($text, '0'), '.');
        return $text === '' ? '0' : $text;
    }
    return (string)$value;
}

function renderArray(array $arr): string
{
    $html = '<div class="array-state">';
    foreach ($arr as $index => $value) {
        $html .= '<div class="arr-element"><span class="arr-key">' . $index . '</span>: ' . h(formatValue($value)) . '</div>';
    }
    $html .= '</div>';
    return $html;
}

function argIsNotNum(string $arg): bool
{
    $normalized = str_replace(',', '.', trim($arg));
    return $normalized === '' || !is_numeric($normalized);
}

function parseInputNumber(string $arg): float
{
    return (float)str_replace(',', '.', trim($arg));
}

function logIteration(array &$steps, int &$iteration, array $arr): void
{
    $iteration++;
    $steps[] = [
        'iteration' => $iteration,
        'array' => $arr,
    ];
}

function sortChoice(array $arr): array
{
    $steps = [];
    $iteration = 0;
    $n = count($arr);

    for ($i = 0; $i < $n - 1; $i++) {
        $min = $i;

        for ($j = $i + 1; $j < $n; $j++) {
            if ($arr[$j] < $arr[$min]) {
                $min = $j;
            }
            logIteration($steps, $iteration, $arr);
        }

        if ($min !== $i) {
            $temp = $arr[$i];
            $arr[$i] = $arr[$min];
            $arr[$min] = $temp;
            logIteration($steps, $iteration, $arr);
        }
    }

    return ['array' => $arr, 'steps' => $steps, 'iterations' => $iteration];
}

function sortBubble(array $arr): array
{
    $steps = [];
    $iteration = 0;
    $n = count($arr);

    for ($j = 0; $j < $n - 1; $j++) {
        for ($i = 0; $i < $n - 1 - $j; $i++) {
            if ($arr[$i] > $arr[$i + 1]) {
                $temp = $arr[$i];
                $arr[$i] = $arr[$i + 1];
                $arr[$i + 1] = $temp;
            }
            logIteration($steps, $iteration, $arr);
        }
    }

    return ['array' => $arr, 'steps' => $steps, 'iterations' => $iteration];
}

function sortShell(array $arr): array
{
    $steps = [];
    $iteration = 0;
    $n = count($arr);

    for ($gap = (int)ceil($n / 2); $gap >= 1; $gap = (int)ceil($gap / 2)) {
        for ($i = $gap; $i < $n; $i++) {
            $val = $arr[$i];
            $j = $i - $gap;

            while ($j >= 0 && $arr[$j] > $val) {
                $arr[$j + $gap] = $arr[$j];
                $j -= $gap;
                logIteration($steps, $iteration, $arr);
            }

            $arr[$j + $gap] = $val;
            logIteration($steps, $iteration, $arr);
        }

        if ($gap === 1) {
            break;
        }
    }

    return ['array' => $arr, 'steps' => $steps, 'iterations' => $iteration];
}

function sortGnome(array $arr): array
{
    $steps = [];
    $iteration = 0;
    $n = count($arr);
    $i = 1;
    $j = 2;

    while ($i < $n) {
        if ($i === 0 || $arr[$i - 1] <= $arr[$i]) {
            $i = $j;
            $j++;
        } else {
            $temp = $arr[$i];
            $arr[$i] = $arr[$i - 1];
            $arr[$i - 1] = $temp;
            $i--;
        }
        logIteration($steps, $iteration, $arr);
    }

    return ['array' => $arr, 'steps' => $steps, 'iterations' => $iteration];
}

function quickSortRecursive(array &$arr, int $left, int $right, array &$steps, int &$iteration): void
{
    $i = $left;
    $j = $right;
    $pivot = $arr[(int)(($left + $right) / 2)];

    while ($i <= $j) {
        while ($arr[$i] < $pivot) {
            $i++;
            logIteration($steps, $iteration, $arr);
        }

        while ($arr[$j] > $pivot) {
            $j--;
            logIteration($steps, $iteration, $arr);
        }

        if ($i <= $j) {
            $temp = $arr[$i];
            $arr[$i] = $arr[$j];
            $arr[$j] = $temp;
            $i++;
            $j--;
            logIteration($steps, $iteration, $arr);
        }
    }

    if ($left < $j) {
        quickSortRecursive($arr, $left, $j, $steps, $iteration);
    }
    if ($i < $right) {
        quickSortRecursive($arr, $i, $right, $steps, $iteration);
    }
}

function sortQuick(array $arr): array
{
    $steps = [];
    $iteration = 0;

    if (count($arr) > 1) {
        quickSortRecursive($arr, 0, count($arr) - 1, $steps, $iteration);
    }

    return ['array' => $arr, 'steps' => $steps, 'iterations' => $iteration];
}

function sortNative(array $arr): array
{
    $steps = [];
    $iteration = 0;
    sort($arr);
    return ['array' => $arr, 'steps' => $steps, 'iterations' => $iteration];
}

$algorithmTitles = [
    'choice' => 'Сортировка выбором',
    'bubble' => 'Пузырьковый алгоритм',
    'shell' => 'Алгоритм Шелла',
    'gnome' => 'Алгоритм садового гнома',
    'quick' => 'Быстрая сортировка',
    'native' => 'Встроенная функция PHP sort()',
];

if (!isset($_POST['element0'])) {
    $error = 'Массив не задан, сортировка невозможна';
} else {
    $arrLength = isset($_POST['arrLength']) ? (int)$_POST['arrLength'] : 0;

    if ($arrLength <= 0) {
        $error = 'Входных данных нет, сортировка невозможна';
    } else {
        $rawArray = [];
        for ($i = 0; $i < $arrLength; $i++) {
            $rawArray[] = (string)($_POST['element' . $i] ?? '');
        }

        foreach ($rawArray as $item) {
            if (argIsNotNum($item)) {
                $error = 'Среди элементов массива есть нечисловое значение: "' . $item . '"';
                break;
            }
        }

        if (!isset($error)) {
            $array = [];
            foreach ($rawArray as $item) {
                $array[] = parseInputNumber($item);
            }

            $algorithm = (string)($_POST['algoritm'] ?? 'choice');
            if (!array_key_exists($algorithm, $algorithmTitles)) {
                $algorithm = 'choice';
            }

            $startTime = microtime(true);

            switch ($algorithm) {
                case 'choice':
                    $result = sortChoice($array);
                    break;
                case 'bubble':
                    $result = sortBubble($array);
                    break;
                case 'shell':
                    $result = sortShell($array);
                    break;
                case 'gnome':
                    $result = sortGnome($array);
                    break;
                case 'quick':
                    $result = sortQuick($array);
                    break;
                case 'native':
                    $result = sortNative($array);
                    break;
                default:
                    $result = sortChoice($array);
            }

            $timeSpent = microtime(true) - $startTime;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат сортировки</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <img src="logo.png" alt="Логотип университета" class="logo">
        <div class="header-text">
            <div>Исламов Е.Р.</div>
            <div>241-353</div>
            <div>Лабораторная работа 7</div>
        </div>
    </div>
</header>

<main class="main-content">
    <section class="card">
        <h1>Результат сортировки массива</h1>

        <?php if (isset($error)): ?>
            <div class="warning-box"><?= h($error) ?></div>
        <?php else: ?>
            <h2><?= h($algorithmTitles[$algorithm]) ?></h2>

            <div class="info-box">
                <p><strong>Исходный массив:</strong></p>
                <?= renderArray($array) ?>

                <p><strong>Проверка валидности:</strong> все элементы массива являются числами</p>
            </div>

            <?php if ($algorithm === 'native'): ?>
                <div class="info-box">
                    <p><strong>Отсортированный массив:</strong></p>
                    <?= renderArray($result['array']) ?>
                </div>
                <p class="final-message">
                    Сортировка завершена, проведено <?= $result['iterations'] ?> итераций.
                    Сортировка заняла <?= number_format($timeSpent, 6, '.', '') ?> секунд.
                </p>
            <?php else: ?>
                <div class="steps-block">
                    <h3>Ход сортировки</h3>

                    <?php if (count($result['steps']) === 0): ?>
                        <p>Массив уже отсортирован или содержит менее 2 элементов.</p>
                    <?php else: ?>
                        <?php foreach ($result['steps'] as $step): ?>
                            <div class="step-card">
                                <div class="step-title">Итерация <?= $step['iteration'] ?></div>
                                <?= renderArray($step['array']) ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="info-box">
                    <p><strong>Итоговый массив:</strong></p>
                    <?= renderArray($result['array']) ?>
                </div>

                <p class="final-message">
                    Сортировка завершена, проведено <?= $result['iterations'] ?> итераций.
                    Сортировка заняла <?= number_format($timeSpent, 6, '.', '') ?> секунд.
                </p>
            <?php endif; ?>
        <?php endif; ?>

        <a href="index.php" class="back-link">Вернуться к форме</a>
    </section>
</main>

<footer class="site-footer">
    ЛР 7 | Сортировка массивов
</footer>
</body>
</html>