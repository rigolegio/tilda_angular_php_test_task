<?php 
    // Тестовое задание номер 1. 
    // Необходимо создать лесенку из чисел от 0 до 100. 
    // 1
    // 2 3 
    // 4 5 6

    $start_value = 1;
    $array_size = 100;
    $step = 1;
    $offset = 0;

    // Создаем массив по значениям, заданным аргументами start_value и array_size.
    $numbers_array = range($start_value, $array_size, $step);

    // Лесенка - это последовательность треугольных чисел, а значит номер строки = количество элементов в ней.
    for($row_number = 1; $row_number < sizeof($numbers_array); $row_number++) {

        // Делаем срез из массива.
        $array_slice = array_slice($numbers_array, $offset, $row_number);
        // Увеличиваем сдвиг на количество элементов в предыдущей строке.
        $offset += $row_number;
        // Собираем строку через метод implode.
        echo implode(' ', $array_slice) . "\n";        

        // Если вышли за пределы последовательности чисел, останавливаем код.
        if ($offset > $array_size) break;
    }

?>