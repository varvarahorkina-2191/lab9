<?php
header('Content-Type: text/html; charset=UTF-8');
require __DIR__ . '/functions.php';
$student = 'Хоркина Варвара Андреевна';
$group = '251-361';
$variant = 10;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Хоркина Варвара Андреевна — 251-361 — Лабораторная 9 — Вариант 10</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="header-content">
        <img class="university-logo" src="assets/mospolytech-logo-white.svg"
             width="240" height="60" alt="Московский Политех">
        <div>
            <p class="eyebrow">Лабораторная работа № 9 · Вариант <?= $variant ?></p>
            <h1>Табулирование функции</h1>
            <p class="author"><?= escapeHtml($student) ?> · Группа <?= escapeHtml($group) ?></p>
        </div>
    </div>
</header>

<main>
<?php
// Исходные значения явно заданы в программе, как требуется в задании.
$start_value = -10;
$encounting = 41;
$step = 1;
$min_value = -100;
$max_value = 100;
$type = 'D';
$loop = 'for';

$typeNames = ['A' => 'Простой текст', 'B' => 'Маркированный список',
    'C' => 'Нумерованный список', 'D' => 'Таблица', 'E' => 'Блоки'];
$loopNames = ['for' => 'for — со счётчиком', 'while' => 'while — с предусловием',
    'do-while' => 'do…while — с постусловием'];
$rows = [];
$error = '';

// Форма позволяет менять исходные значения без редактирования кода.
try {
    $start_value = readNumber('start', $start_value);
    $encounting = readNumber('count', $encounting);
    $step = readNumber('step', $step);
    $min_value = readNumber('minimum', $min_value);
    $max_value = readNumber('maximum', $max_value);

    if ($encounting < 1 || $encounting > 10000 || floor($encounting) != $encounting) {
        throw new Exception('Количество значений должно быть целым числом от 1 до 10000.');
    }
    if ($step == 0) {
        throw new Exception('Шаг не должен быть равен нулю.');
    }
    if ($min_value >= $max_value) {
        throw new Exception('Нижняя граница должна быть меньше верхней.');
    }
    if (abs($start_value) > 1000000 || abs($step) > 1000000) {
        throw new Exception('Начало и шаг по модулю должны быть не больше 1000000.');
    }
    if (isset($_GET['type'])) {
        if (!is_string($_GET['type']) || !isset($typeNames[$_GET['type']])) {
            throw new Exception('Выберите один из типов вёрстки A–E.');
        }
        $type = $_GET['type'];
    }
    if (isset($_GET['loop'])) {
        if (!is_string($_GET['loop']) || !isset($loopNames[$_GET['loop']])) {
            throw new Exception('Выберите цикл из списка.');
        }
        $loop = $_GET['loop'];
    }

    $rows = calculateRows($start_value, (int) $encounting, $step,
        $min_value, $max_value, $loop);
} catch (Exception $exception) {
    $error = $exception->getMessage();
}
?>
    <section class="panel" aria-labelledby="formula-heading">
        <h2 id="formula-heading">Функция варианта 10</h2>
        <p class="intro">Номер в списке — 30. Формула выбирается по значению аргумента x.</p>
        <ul class="formula-list">
            <li><strong>3 / x + x / 3 − 5</strong><span>при x ≤ 10</span></li>
            <li><strong>(x − 7) · (x / 8)</strong><span>при 10 &lt; x &lt; 20</span></li>
            <li><strong>3 · x + 2</strong><span>при x ≥ 20</span></li>
        </ul>
        <p class="hint">При x = 0 значение — error. Результаты округляются до трёх знаков после точки.</p>
    </section>

    <section class="panel" aria-labelledby="settings-heading">
        <h2 id="settings-heading">Параметры вычисления</h2>
        <form action="index.php" method="get">
            <div class="fields">
                <label for="start">Начальное значение x
                    <input id="start" name="start" type="number" step="any" min="-1000000" max="1000000" value="<?= escapeHtml($start_value) ?>" required>
                </label>
                <label for="count">Количество значений
                    <input id="count" name="count" type="number" min="1" max="10000" value="<?= escapeHtml($encounting) ?>" required>
                </label>
                <label for="step">Шаг изменения x
                    <input id="step" name="step" type="number" step="any" min="-1000000" max="1000000" value="<?= escapeHtml($step) ?>" required>
                </label>
                <label for="minimum">Нижняя граница f(x)
                    <input id="minimum" name="minimum" type="number" step="any" value="<?= escapeHtml($min_value) ?>" required>
                </label>
                <label for="maximum">Верхняя граница f(x)
                    <input id="maximum" name="maximum" type="number" step="any" value="<?= escapeHtml($max_value) ?>" required>
                </label>
                <label for="type">Способ вывода
                    <select id="type" name="type">
                        <?php foreach ($typeNames as $key => $name): ?>
                        <option value="<?= $key ?>"<?= $key === $type ? ' selected' : '' ?>><?= $key ?> — <?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label for="loop">Вид цикла
                    <select id="loop" name="loop">
                        <?php foreach ($loopNames as $key => $name): ?>
                        <option value="<?= $key ?>"<?= $key === $loop ? ' selected' : '' ?>><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <div class="actions">
                <button type="submit">Рассчитать</button>
                <a class="reset-link" href="index.php">Исходные значения</a>
            </div>
        </form>
        <p class="hint">Вычисления прекращаются, если f(x) &lt; нижней границы или f(x) ≥ верхней. Последнее вычисленное значение остаётся в результате.</p>
    </section>

    <?php if ($error !== ''): ?>
    <p class="error" role="alert"><?= escapeHtml($error) ?></p>
    <?php else: ?>
    <section class="panel" aria-labelledby="results-heading">
        <div class="section-heading">
            <h2 id="results-heading">Вычисленные значения</h2>
            <p class="result-count">Получено строк: <?= count($rows) ?></p>
        </div>
        <?php
        // Конструкция выбора формирует все пять видов вёрстки.
        switch ($type) {
            case 'A':
                foreach ($rows as $i => $row) {
                    if ($i > 0) {
                        echo '<br>';
                    }
                    echo 'f(' . formatArgument($row['x']) . ')=' . formatValue($row['y']);
                }
                break;
            case 'B':
            case 'C':
                $tag = $type === 'B' ? 'ul' : 'ol';
                echo '<' . $tag . ' class="value-list">';
                foreach ($rows as $row) {
                    echo '<li>f(' . formatArgument($row['x']) . ')=' . formatValue($row['y']) . '</li>';
                }
                echo '</' . $tag . '>';
                break;
            case 'D':
                echo '<table class="values-table"><caption>Аргументы и значения функции</caption>';
                echo '<thead><tr><th scope="col">№</th><th scope="col">x</th><th scope="col">f(x)</th></tr></thead><tbody>';
                foreach ($rows as $i => $row) {
                    echo '<tr><td>' . ($i + 1) . '</td><td>' . formatArgument($row['x']) . '</td><td>' . formatValue($row['y']) . '</td></tr>';
                }
                echo '</tbody></table>';
                break;
            case 'E':
                echo '<div class="value-blocks">';
                foreach ($rows as $row) {
                    echo '<div class="value-block">f(' . formatArgument($row['x']) . ')=' . formatValue($row['y']) . '</div>';
                }
                echo '</div>';
                break;
        }
        ?>
    </section>

    <?php $statistics = calculateStatistics($rows); ?>
    <section class="panel" aria-labelledby="statistics-heading">
        <h2 id="statistics-heading">Итоговые значения</h2>
        <dl class="statistics">
            <div><dt>Минимум</dt><dd><?= formatValue($statistics['min']) ?></dd></div>
            <div><dt>Максимум</dt><dd><?= formatValue($statistics['max']) ?></dd></div>
            <div><dt>Сумма</dt><dd><?= formatValue($statistics['sum']) ?></dd></div>
            <div><dt>Среднее</dt><dd><?= formatValue($statistics['average']) ?></dd></div>
        </dl>
        <p class="hint">В статистике учтено чисел: <?= $statistics['count'] ?>. Ошибок: <?= count($rows) - $statistics['count'] ?>. Значения error не участвуют в расчёте.</p>
        <?php if (count($rows) < $encounting || outsideLimits($rows[count($rows) - 1]['y'], $min_value, $max_value)): ?>
        <p class="stop-message">Вычисления остановлены по границе значений функции.</p>
        <?php else: ?>
        <p class="stop-message">Вычислено заданное количество значений.</p>
        <?php endif; ?>
    </section>
    <?php endif; ?>
</main>

<footer class="site-footer">
    <p>Тип вёрстки <?= $type ?> — <?= $typeNames[$type] ?> <span>· Цикл <?= escapeHtml($loop) ?></span></p>
</footer>
</body>
</html>
