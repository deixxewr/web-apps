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
            $current_page = false;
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
            $current_page = true;
            echo $link;
        ?>"<?php
            if ($current_page) echo ' class="selected_menu"';
        ?>><?php echo $name; ?></a>
    </nav>
</header>

<main>
    <h1>Контактная информация</h1>

    <h2>Автор работы</h2>
    <p>
        Данная лабораторная работа выполнена студентом группы 241-353 Исламовым Евгением в учебных целях. В процессе работы были
        закреплены базовые навыки использования языка PHP, внедрения PHP-кода внутрь HTML,
        вывода строк, работы с переменными, условным оператором и функцией даты. Это позволяет
        понять общий принцип формирования динамических веб-страниц.
    </p>

    <h2>Выводы по работе</h2>
    <p>
        В результате выполнения лабораторной работы был создан сайт из трёх страниц с единым
        стилем оформления. Статический HTML был частично заменён на PHP-код. С помощью этого
        были динамически сформированы заголовок страницы, подвал с датой и временем, меню,
        строка таблицы и изменяемое изображение.
    </p>

    <table>
        <?php echo '<tr><td>Элемент</td><td>Тип</td><td>Реализация</td></tr>'; ?>
        <tr>
            <td><?php echo 'Меню'; ?></td>
            <td><?php echo 'Динамическое'; ?></td>
            <td><?php echo 'Через PHP'; ?></td>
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