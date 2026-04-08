<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <?php $title = "Исламов Е.Р., группа 241-353, ЛР 1."; ?>
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav>
        <a href="<?php
            $name = 'Главная';
            $link = 'page1.php';
            $current_page = true;
            echo $link;
        ?>"<?php
            if ($current_page) echo ' class="selected_menu"';
        ?>><?php echo $name; ?></a>

        <a href="<?php
            $name = 'Технологии';
            $link = 'page2.php';
            $current_page = false;
            echo $link;
        ?>"<?php
            if ($current_page) echo ' class="selected_menu"';
        ?>><?php echo $name; ?></a>

        <a href="<?php
            $name = 'Контакты';
            $link = 'page3.php';
            $current_page = false;
            echo $link;
        ?>"<?php
            if ($current_page) echo ' class="selected_menu"';
        ?>><?php echo $name; ?></a>
    </nav>
</header>

<main>
    <h1>Мой учебный сайт на PHP</h1>

    <h2>О проекте</h2>
    <p>
        Этот сайт создан в рамках лабораторной работы по изучению языка PHP. Цель работы состоит
        в том, чтобы научиться преобразовывать статический HTML-контент в динамический, используя
        встроенные возможности PHP. В процессе выполнения работы создаются три страницы с единым
        стилем оформления, общим меню и повторяющимися элементами структуры. При этом часть
        содержимого выводится не напрямую в HTML, а формируется программно.
    </p>

    <h2>Зачем нужен PHP</h2>
    <p>
        PHP применяется для генерации HTML-кода на стороне сервера. Это позволяет формировать
        страницы в зависимости от различных условий: времени, параметров пользователя, данных
        из базы данных и других факторов. В данной лабораторной работе используется простейший
        подход: динамически выводится заголовок страницы, элементы меню, строка таблицы,
        содержимое второй строки таблицы, а также фотография, которая изменяется в зависимости
        от текущей секунды системного времени.
    </p>

    <table>
        <?php echo '<tr><td>Раздел</td><td>Назначение</td><td>Технология</td></tr>'; ?>
        <tr>
            <td><?php echo 'Главная'; ?></td>
            <td><?php echo 'Описание проекта'; ?></td>
            <td><?php echo 'PHP + HTML'; ?></td>
        </tr>
    </table>

    <div>
        <?php
            echo '<img src="fotos/foto'.(date('s') % 2 + 1).'.jpg" alt="Меняющееся фото">';
        ?>
    </div>
</main>

<footer>
    <?php echo 'Сформировано ' . date('d.m.Y \в H-i:s'); ?>
</footer>

</body>
</html>