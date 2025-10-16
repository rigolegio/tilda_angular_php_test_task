<?php 
    // Тестовое задание номер 2. 
    // Нужно заполнить массив 5 на 7 случайными уникальными числами от 1 до 1000.
    // Вывести получившийся массив и суммы по строкам и по столбцам.

    // Определяем аргументы из задания.
    $rows = 5;
    $columns = 7;

    // Установил этот аргумент равным 6 сугубо ради визуальной составляющей для понятного отображения массива.
    $pad_length = 6;

    function drawMatrix($rows, $columns, $pad_length, $row_sums, $column_sums, $matrix) {
        /* 
            Вывод полученного массива с суммами по строкам и таблицам.
        */

        for ($row = 0; $row < $rows; $row++) {
            for ($col = 0; $col < $columns; $col++) {
                // Построчно выводим основные элементы массива.
                echo str_pad($matrix[$row][$col], $pad_length, ' ', STR_PAD_RIGHT);
            }
            // Прибавляем разделитель "|" и добавляем суммы строк в конце каждой строки.
            echo " |" . str_pad($row_sums[$row], $pad_length, ' ', STR_PAD_LEFT) . "\n";
        }
        // Добавляем разделитель в виде "-" для лучшего визуального восприятия.
        echo "-" . str_pad('-', $columns*$pad_length, '-', STR_PAD_LEFT) . "\n";

        // Выводим суммы столбцов.
        for ($i = 0; $i < sizeof($column_sums); $i++) {
            echo str_pad($column_sums[$i], $pad_length, ' ', STR_PAD_RIGHT);
        }
    }

    function getColumnSums($columns, $matrix) {
        /*
            Получаем суммы столбцов.
        */
        for($i = 0; $i < $columns;  $i++) {
            $column_number_series = array_column($matrix, $i);
            $array[$i] = array_sum($column_number_series);
        }

        return $array;
    }
    
    function getMatrixArray($rows, $columns, $array) {
        /* 
        Заполняем матричный массив.
        */
        $matrix_index = 0;
        
        // Перебираем строки
        for ($i = 0; $i < $rows; $i++) {
            // Перебираем столбцы
            for ($j = 0; $j < $columns; $j++) {
                // Для каждой i-ой строки и j-ого столбца берем число из нашего массива с уникальными числами по инкрементируемому индексу.
                $matrix[$i][$j] = $array[$matrix_index];
                $matrix_index++;
            }
        }
        
        return $matrix;
    }
    
    function getUniqueNumbersArray($matrix_number_count) {
        /* 
            Генерируем массив уникальных чисел от 1 до 1000. 
        */
        for($i = 0; $i < $matrix_number_count; $i++) {
            $array[] = rand(1, 1000);
        }

        return $array;
    }
    
    // Определяем общее количество чисел в матрице.
    $matrix_number_count = $rows * $columns;
    // Генерируем массив с уникальными числами.
    $unique_numbers_array = getUniqueNumbersArray($matrix_number_count);
    // Заполняем массив 5х7 уникальными числами.
    $matrix = getMatrixArray($rows, $columns, $unique_numbers_array);

    // Вычисляем суммы последовательностей в строках и столбцах и заполняем массивы row_sums и column_sums.
    $row_sums = array_map('array_sum', $matrix);
    $column_sums = getColumnSums($columns, $matrix);

    // Вызываем функцию вывода данных массива.
    drawMatrix($rows, $columns, $pad_length, $row_sums, $column_sums, $matrix);


?>