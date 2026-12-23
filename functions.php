<?php
// Функция варианта 10. Номер в списке — 30.
function calculateFunction($x) {
    if ($x <= 10) {
        if ($x == 0) {
            return 'error';
        }
        return 3 / $x + $x / 3 - 5;
    } elseif ($x < 20) {
        return ($x - 7) * ($x / 8);
    } else {
        return 3 * $x + 2;
    }
}

// Ошибка деления на ноль не является числом и не останавливает цикл.
function outsideLimits($value, $minimum, $maximum) {
    return $value !== 'error' && ($value < $minimum || $value >= $maximum);
}

// Все три цикла делают одно и то же. Отличается способ организации повторений.
function calculateRows($start, $count, $step, $minimum, $maximum, $loop) {
    $rows = [];
    if ($count <= 0) {
        return $rows;
    }

    switch ($loop) {
        case 'for':
            for ($i = 0; $i < $count; $i++) {
                $x = $start + $i * $step;
                $value = calculateFunction($x);
                $rows[] = ['x' => $x, 'y' => $value];
                if (outsideLimits($value, $minimum, $maximum)) {
                    break;
                }
            }
            break;

        case 'while':
            $i = 0;
            $stop = false;
            while ($i < $count && !$stop) {
                $x = $start + $i * $step;
                $value = calculateFunction($x);
                $rows[] = ['x' => $x, 'y' => $value];
                $stop = outsideLimits($value, $minimum, $maximum);
                $i++;
            }
            break;

        case 'do-while':
            $i = 0;
            do {
                $x = $start + $i * $step;
                $value = calculateFunction($x);
                $rows[] = ['x' => $x, 'y' => $value];
                $i++;
            } while ($i < $count && !outsideLimits($value, $minimum, $maximum));
            break;
    }
    return $rows;
}

// Считаем статистику по исходным значениям, округляем только при выводе.
function calculateStatistics($rows) {
    $sum = 0;
    $count = 0;
    $minimum = null;
    $maximum = null;

    foreach ($rows as $row) {
        if ($row['y'] === 'error') {
            continue;
        }
        $value = $row['y'];
        $sum += $value;
        $count++;
        if ($minimum === null || $value < $minimum) {
            $minimum = $value;
        }
        if ($maximum === null || $value > $maximum) {
            $maximum = $value;
        }
    }

    $average = null;
    if ($count > 0) {
        $average = $sum / $count;
    }
    return ['count' => $count, 'sum' => $sum, 'min' => $minimum,
        'max' => $maximum, 'average' => $average];
}

function formatValue($value) {
    if ($value === 'error') {
        return 'error';
    }
    if ($value === null) {
        return 'нет числовых значений';
    }
    $rounded = round($value, 3);
    if ($rounded == 0) {
        $rounded = 0;
    }
    return number_format($rounded, 3, '.', '');
}

function formatArgument($value) {
    if ($value == 0) {
        return '0';
    }
    // Не показываем погрешности вроде 0.30000000000000004.
    return sprintf('%.15g', $value);
}

// Читаем настройки формы и не допускаем текст вместо числа.
function readNumber($name, $default) {
    if (!isset($_GET[$name])) {
        return $default;
    }
    $number = filter_var($_GET[$name], FILTER_VALIDATE_FLOAT);
    if ($number === false || !is_finite((float) $number)) {
        throw new Exception('Проверьте числовые поля: нужны конечные числа.');
    }
    return $number;
}

function escapeHtml($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}
