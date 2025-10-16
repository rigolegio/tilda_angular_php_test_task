<?php

function getUserCityByIP($ip = null) {
    /*
        Функция отдает город в зависимости от IP-адреса пришедшего пользователя.
    */

    $ip = $_SERVER['REMOTE_ADDR'];
    // $ip = '91.84.111.152';

    // В случае, если запускаем с localhost, как делаю и я сам сейчас, 
    // то можем вручную подсунуть любой город, которым должна ответить API Sypex Geo.
    if ($ip === '127.0.0.1' || $ip === '::1') {
        return isset($_GET['test_city']) ? $_GET['test_city'] : 'Краснодар';
    }
    
    try {
        // Используем API Sypex Geo. Механизм работает - послали запрос с IP, получили данные в ответ, 
        // но, честно говоря, есть сомнения в том, что определяет он корректно. Есть расхождения в показаниях с другими сервисами.

        $url = "http://api.sypexgeo.net/json/" . $ip;
        $response = file_get_contents($url);

        $data = json_decode($response, true);

        if (isset($data['city']['name_ru'])) {
            return $data['city']['name_ru'];
        }
        
    } catch (Exception $e) {
        // Обрабатываем в исключение ошибку сервиса
        error_log("Geo IP error: " . $e->getMessage());
        return null;
    }
    
}

function getPhoneByCity($city, $cityPhones, $defaultPhone) {
    /*
        Функция отдает номер телефона офиса в зависимости от города.
    */
    if ($city && isset($cityPhones[$city])) {
        return $cityPhones[$city];
    }
    
    // Пробуем найти похожий город (на случай различий в названиях)
    if ($city) {
        foreach ($cityPhones as $cityName => $phone) {
            if (stripos($cityName, $city) !== false || stripos($city, $cityName) !== false) {
                return $phone;
            }
        }
    }
    
    return $defaultPhone;
}

function getUserCityLocated($city, $cityPhones) {
    /* 
        Определяем, есть ли город в базе офисов.
    */
    foreach ($cityPhones as $cityName => $phone) {
            if (stripos($cityName, $city) !== false || stripos($city, $cityName) !== false) {
                return $check_flag = 'true';
            }
        }
    return $check_flag = 'false';

}

?>