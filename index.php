<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Moscow');

$studentName = 'Исламов Е.Р.';
$groupName = '241-353';
$labNumber = 'Лабораторная работа 5';

$pageTitle = $studentName . ' | ' . $groupName . ' | ' . $labNumber;

$htmlType = $_GET['html_type'] ?? 'TABLE';
$content = $_GET['content'] ?? null;

if ($htmlType !== 'TABLE' && $htmlType !== 'DIV') {
    $htmlType = 'TABLE';
}

if ($content !== null) {
    $content = (int)$content;
    if ($content < 2 || $content > 9) {
        $content = null;
    }
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function buildMainMenuLink(string $type, ?int $content): string
{
    $link = '?html_type=' . urlencode($type);
    if ($content !== null) {
        $link .= '&content=' . $content;
    }
    return $link;
}

function buildSideMenuLink(?int $content, string $htmlType): string
{
    $link = '?';
    $params = [];

    if ($content !== null) {
        $params[] = 'content=' . $content;
    }

    if ($htmlType === 'DIV') {
        $params[] = 'html_type=DIV';
    } elseif ($htmlType === 'TABLE' && isset($_GET['html_type'])) {
        $params[] = 'html_type=TABLE';
    }

    return $link . implode('&', $params);
}

function numAsLink(int $num): string
{
    if ($num >= 2 && $num <= 9) {
        return '<a href="?content=' . $num . '">' . $num . '</a>';
    }
    return (string)$num;
}

function getRowHtml(int $n): string
{
    $html = '';
    for ($i = 2; $i <= 9; $i++) {
        $html .= '<div class="mul-line">'
            . numAsLink($n)
            . ' × '
            . numAsLink($i)
            . ' = '
            . numAsLink($n * $i)
            . '</div>';
    }
    return $html;
}

function outTableForm(?int $content): void
{
    if ($content === null) {
        echo '<table class="mul-table"><tr>';
        for ($n = 2; $n <= 9; $n++) {
            echo '<td class="mul-cell">';
            echo getRowHtml($n);
            echo '</td>';
        }
        echo '</tr></table>';
    } else {
        echo '<table class="mul-table single-table"><tr><td class="mul-cell single-cell">';
        echo getRowHtml($content);
        echo '</td></tr></table>';
    }
}

function outDivForm(?int $content): void
{
    if ($content === null) {
        echo '<div class="mul-grid">';
        for ($n = 2; $n <= 9; $n++) {
            echo '<div class="mul-block">';
            echo getRowHtml($n);
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<div class="mul-grid single-grid">';
        echo '<div class="mul-block single-block">';
        echo getRowHtml($content);
        echo '</div>';
        echo '</div>';
    }
}

function getFooterText(string $htmlType, ?int $content): string
{
    $layoutText = $htmlType === 'DIV' ? 'Блочная верстка' : 'Табличная верстка';
    $contentText = $content === null
        ? 'Полная таблица умножения'
        : 'Таблица умножения на ' . $content;

    return $layoutText . ' | ' . $contentText;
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
    <div class="header-top">
        <img src="logo.png" alt="Логотип университета" class="logo">
        <div class="header-info">
            <div><?= h($studentName) ?></div>
            <div><?= h($groupName) ?></div>
            <div><?= h($labNumber) ?></div>
        </div>
    </div>

    <nav class="top-menu">
        <a
            href="<?= h(buildMainMenuLink('TABLE', $content)) ?>"
            class="<?= isset($_GET['html_type']) && $htmlType === 'TABLE' ? 'selected' : '' ?>"
        >
            Табличная верстка
        </a>
        <a
            href="<?= h(buildMainMenuLink('DIV', $content)) ?>"
            class="<?= $htmlType === 'DIV' ? 'selected' : '' ?>"
        >
            Блочная верстка
        </a>
    </nav>
</header>

<div class="page-layout">
    <aside class="side-menu">
        <a
            href="<?= h(buildSideMenuLink(null, $htmlType)) ?>"
            class="<?= $content === null ? 'selected' : '' ?>"
        >
            Всё
        </a>

        <?php for ($i = 2; $i <= 9; $i++): ?>
            <a
                href="<?= h(buildSideMenuLink($i, $htmlType)) ?>"
                class="<?= $content === $i ? 'selected' : '' ?>"
            >
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </aside>

    <main class="main-content">
        <section class="card">
            <h1>
                <?= $content === null ? 'Полная таблица умножения' : 'Таблица умножения на ' . $content ?>
            </h1>

            <?php
            if ($htmlType === 'DIV') {
                outDivForm($content);
            } else {
                outTableForm($content);
            }
            ?>
        </section>
    </main>
</div>

<footer class="site-footer">
    <?= h(getFooterText($htmlType, $content)) ?> |
    <?= date('d.m.Y H:i:s') ?>
</footer>
</body>
</html>