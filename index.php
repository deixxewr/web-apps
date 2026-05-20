<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа 7</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function setHTML(element, txt) {
            if ('innerHTML' in element) {
                element.innerHTML = txt;
            } else {
                var range = document.createRange();
                range.selectNodeContents(element);
                range.deleteContents();
                var fragment = range.createContextualFragment(txt);
                element.appendChild(fragment);
            }
        }

        function addElement() {
            var table = document.getElementById('elements');
            var index = table.rows.length;
            var row = table.insertRow(index);

            var keyCell = row.insertCell(0);
            keyCell.className = 'index-cell';
            setHTML(keyCell, index);

            var inputCell = row.insertCell(1);
            inputCell.className = 'element-cell';
            setHTML(inputCell, '<input type="text" name="element' + index + '" class="array-input">');

            document.getElementById('arrLength').value = table.rows.length;
        }
    </script>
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
        <h1>Ввод массива для сортировки</h1>

        <form method="post" action="sort.php" target="_blank" class="array-form">
            <div class="form-row">
                <label for="algoritm">Алгоритм сортировки</label>
                <select name="algoritm" id="algoritm">
                    <option value="choice">Сортировка выбором</option>
                    <option value="bubble">Пузырьковый алгоритм</option>
                    <option value="shell">Алгоритм Шелла</option>
                    <option value="gnome">Алгоритм садового гнома</option>
                    <option value="quick">Быстрая сортировка</option>
                    <option value="native">Встроенная функция PHP sort()</option>
                </select>
            </div>

            <div class="elements-block">
                <div class="elements-title">Элементы массива</div>

                <table id="elements" class="elements-table">
                    <tr>
                        <td class="index-cell">0</td>
                        <td class="element-cell">
                            <input type="text" name="element0" class="array-input">
                        </td>
                    </tr>
                </table>
            </div>

            <input type="hidden" name="arrLength" id="arrLength" value="1">

            <div class="buttons-row">
                <input type="button" value="Добавить еще один элемент" onclick="addElement()">
                <button type="submit">Сортировать массив</button>
            </div>
        </form>
    </section>
</main>

<footer class="site-footer">
    ЛР 7 | Ввод данных и сортировка массивов
</footer>
</body>
</html>