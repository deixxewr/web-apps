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
            $current_page = true;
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
    <h1>Использование PHP в веб-разработке</h1>

    <h2>Динамический контент</h2>
    <p>
        Динамический контент отличается от статического тем, что он не хранится в готовом виде
        как неизменяемый HTML-файл, а создаётся в момент обращения пользователя к странице.
        Сервер выполняет PHP-код, формирует HTML и отправляет готовый результат браузеру.
        Благодаря этому можно делать страницы более гибкими, удобными и функциональными.
    </p>

    <h2>Преимущества технологии</h2>
    <p>
        Использование PHP удобно для создания меню, таблиц, блоков навигации, повторяющихся
        частей сайта и других компонентов. Даже простые переменные и оператор if уже позволяют
        менять поведение страницы. В данной работе демонстрируется выбор активного пункта меню,
        вывод текущей даты и выбор изображения по условию, связанному с чётностью секунды.
    </p>

    <table>
        <?php echo '<tr><td>Функция</td><td>Описание</td><td>Пример</td></tr>'; ?>
        <tr>
            <td><?php echo 'date()'; ?></td>
            <td><?php echo 'Вывод даты и времени'; ?></td>
            <td><?php echo 'date("d.m.Y")'; ?></td>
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