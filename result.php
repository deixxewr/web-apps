<?php
declare(strict_types=1);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function splitChars(string $text): array
{
    return preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
}

function isLetter(string $char): bool
{
    return preg_match('/\p{L}/u', $char) === 1;
}

function isUpperLetter(string $char): bool
{
    return preg_match('/\p{Lu}/u', $char) === 1;
}

function isLowerLetter(string $char): bool
{
    return preg_match('/\p{Ll}/u', $char) === 1;
}

function isDigitChar(string $char): bool
{
    return preg_match('/\p{N}/u', $char) === 1;
}

function isPunctuationChar(string $char): bool
{
    return preg_match('/\p{P}/u', $char) === 1;
}

function analyzeText(string $text): array
{
    $chars = splitChars($text);

    $charCount = count($chars);
    $letters = 0;
    $lowerLetters = 0;
    $upperLetters = 0;
    $punctuation = 0;
    $digits = 0;

    $symbolStats = [];

    foreach ($chars as $char) {
        if (isLetter($char)) {
            $letters++;
        }

        if (isLowerLetter($char)) {
            $lowerLetters++;
        }

        if (isUpperLetter($char)) {
            $upperLetters++;
        }

        if (isPunctuationChar($char)) {
            $punctuation++;
        }

        if (isDigitChar($char)) {
            $digits++;
        }

        $lowerChar = mb_strtolower($char, 'UTF-8');
        if (isset($symbolStats[$lowerChar])) {
            $symbolStats[$lowerChar]++;
        } else {
            $symbolStats[$lowerChar] = 1;
        }
    }

    preg_match_all('/[\p{L}\p{N}]+/u', mb_strtolower($text, 'UTF-8'), $wordMatches);
    $wordsList = $wordMatches[0] ?? [];

    $wordCount = count($wordsList);
    $wordStats = [];

    foreach ($wordsList as $word) {
        if ($word === '') {
            continue;
        }

        if (isset($wordStats[$word])) {
            $wordStats[$word]++;
        } else {
            $wordStats[$word] = 1;
        }
    }

    ksort($symbolStats);
    ksort($wordStats);

    return [
        'charCount' => $charCount,
        'letters' => $letters,
        'lowerLetters' => $lowerLetters,
        'upperLetters' => $upperLetters,
        'punctuation' => $punctuation,
        'digits' => $digits,
        'wordCount' => $wordCount,
        'symbolStats' => $symbolStats,
        'wordStats' => $wordStats,
    ];
}

$text = $_POST['data'] ?? '';
$hasText = trim($text) !== '';

if ($hasText) {
    $result = analyzeText($text);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат анализа текста</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <img src="logo.png" alt="Логотип университета" class="logo">
        <div class="header-text">
            <div>Исламов Е.Р.</div>
            <div>241-353</div>
            <div>Лабораторная работа 8</div>
        </div>
    </div>
</header>

<main class="main-content">
    <section class="card">
        <h1>Результат анализа текста</h1>

        <?php if (!$hasText): ?>
            <div class="warning-box">Нет текста для анализа</div>
        <?php else: ?>
            <h2>Исходный текст</h2>
            <div class="source-text"><?= nl2br(h($text)) ?></div>

            <h2>Информация о тексте</h2>
            <table class="result-table">
                <tr>
                    <td>Количество символов (включая пробелы)</td>
                    <td><?= $result['charCount'] ?></td>
                </tr>
                <tr>
                    <td>Количество букв</td>
                    <td><?= $result['letters'] ?></td>
                </tr>
                <tr>
                    <td>Количество строчных букв</td>
                    <td><?= $result['lowerLetters'] ?></td>
                </tr>
                <tr>
                    <td>Количество заглавных букв</td>
                    <td><?= $result['upperLetters'] ?></td>
                </tr>
                <tr>
                    <td>Количество знаков препинания</td>
                    <td><?= $result['punctuation'] ?></td>
                </tr>
                <tr>
                    <td>Количество цифр</td>
                    <td><?= $result['digits'] ?></td>
                </tr>
                <tr>
                    <td>Количество слов</td>
                    <td><?= $result['wordCount'] ?></td>
                </tr>
            </table>

            <h2>Вхождения каждого символа</h2>
            <table class="result-table">
                <tr>
                    <th>Символ</th>
                    <th>Количество</th>
                </tr>
                <?php foreach ($result['symbolStats'] as $symbol => $count): ?>
                    <tr>
                        <td>
                            <?php
                            if ($symbol === ' ') {
                                echo '[пробел]';
                            } elseif ($symbol === "\n") {
                                echo '[перенос строки]';
                            } elseif ($symbol === "\t") {
                                echo '[табуляция]';
                            } else {
                                echo h($symbol);
                            }
                            ?>
                        </td>
                        <td><?= $count ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <h2>Список слов и количество вхождений</h2>
            <table class="result-table">
                <tr>
                    <th>Слово</th>
                    <th>Количество</th>
                </tr>
                <?php foreach ($result['wordStats'] as $word => $count): ?>
                    <tr>
                        <td><?= h($word) ?></td>
                        <td><?= $count ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <a href="index.html" class="back-link">Другой анализ</a>
    </section>
</main>

<footer class="site-footer">
    ЛР 8 | Результат анализа
</footer>
</body>
</html>