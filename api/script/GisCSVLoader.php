<?php

if (empty($_SERVER['DOCUMENT_ROOT'])) {
    // Для запуска из консоли
    $_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../');
    require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
} else {
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
}

$start = microtime(true);
class GisCSVLoader
{
    private $columnHandlers = [
        0  => 'NAME',            // Наименование NAME
        1  => 'DESCRIPTION',     // Описание DETAIL_TEXT
        2  => 'CATEGORIES',      // Рубрики PLACE_TYPE
        3  => 'ADDRESS',         // Адрес PLACE_ADRESS
        4  => 'ADDRESS_COMMENT', // Комментарий к адресу
        5  => 'POSTAL_CODE',     // Почтовый индекс
        6  => 'MICRO_DISTRICT',  // Микрорайон
        7  => 'DISTRICT',        // Район
        8  => 'CITY',            // Город
        9  => 'NEIGHBOURHOOD',   // Округ
        10 => 'REGION',          // Район
        11 => 'COUNTRY',         // Страна
        12 => 'SCHEDULE',        // Часы работы PLACE_WORK_TIME
        13 => 'TIME_ZONE',       // Часовой пояс
        14 => 'RANK',            // Рейтинг
        15 => 'FEEDBACKS_COUNT', // Количество отзывов
        16 => 'PHONE_1',         // Телефон 1
        17 => 'PHONE_2',         // Телефон 2
        18 => 'PHONE_3',         // Телефон 3
        19 => 'EMAIL_1',         // Почтовый ящик 1
        20 => 'EMAIL_2',         // Почтовый ящик 2
        21 => 'EMAIL_3',         // Почтовый ящик 3
        22 => 'SITE_1',          // Сайт 1
        23 => 'SITE_2',          // Сайт 2
        24 => 'SITE_3',          // Сайт 3
        25 => '',                // Instagram 1
        26 => '',                // Instagram 2
        27 => '',                // Instagram 3
        28 => '',                // Twitter 1
        29 => '',                // Twitter 2
        30 => '',                // Twitter 3
        31 => '',                // Facebook 1
        32 => '',                // Facebook 2
        33 => '',                // Facebook 3
        34 => 'VK_1',            // VK 1
        35 => '',                // VK 2
        36 => '',                // VK 3
        37 => 'WHATSAPP_1',      // WhatsApp 1 PLACE_ADMIN_WHATSAPP
        38 => 'WHATSAPP_2',      // WhatsApp 2
        39 => 'WHATSAPP_3',      // WhatsApp 3
        40 => '',                // Viber 1
        41 => '',                // Viber 2
        42 => '',                // Viber 3
        43 => 'TELEGRAM_1',      // Telegram 1
        44 => 'TELEGRAM_2',      // Telegram 2
        45 => 'TELEGRAM_3',      // Telegram 3
        46 => '',                // Youtube 1
        47 => '',                // Youtube 2
        48 => '',                // Youtube 3
        49 => '',                // Skype 1
        50 => '',                // Skype 2
        51 => '',                // Skype 3
        52 => 'LATITUDE',        // Широта PLACE_ON_MAP
        53 => 'LONGITUDE',       // Долгота
        54 => '',                // 2GIS_URL
    ];

    public function parseDir($dir)
    {
        $data = [];
        $cities = self::scanDir($dir);

        foreach ($cities as $city) {

            CFG::dump($dir . $city, false);
            if ($handle = fopen($dir . $city, 'r')) {
                $row = 0;
                while ($data = fgetcsv($handle, 1000, ',')) {

                    for ($i = 0; $i < count($data); $i++) {
                        $items[$row][$this->columnHandlers[$i]] = $data[$i];
                    }
                    $row++;
                }
                fclose($handle);
            }
            CFG::dump(count($items), false);
            $buffer = fopen($_SERVER['DOCUMENT_ROOT'] . '/local/parser/' . $city, 'w');

            $places[] = [
                'Наименование',
                'Город',
                'Адрес',
                'Телефон 1',
                'Телефон 2',
                'Телефон 3',
                'E-mail 1',
                'E-mail 2',
                'E-mail 3',
                'Телеграм 1',
                'Телеграм 2',
                'Телеграм 3'
            ];
            foreach ($items as $number => $item) {

                if ($number == 0) continue; // Первая строка - названия полей
                $places[] = [
                    CStringHelper::toWin(trim($item['NAME'])),
                    CStringHelper::toWin(trim($item['CITY'])),
                    CStringHelper::toWin(trim($item['ADDRESS'])),
                    CStringHelper::toWin($item['PHONE_1']),
                    CStringHelper::toWin($item['PHONE_2']),
                    CStringHelper::toWin($item['PHONE_3']),
                    CStringHelper::toWin($item['EMAIL_1']),
                    CStringHelper::toWin($item['EMAIL_2']),
                    CStringHelper::toWin($item['EMAIL_3']),
                    CStringHelper::toWin($item['TELEGRAM_1']),
                    CStringHelper::toWin($item['TELEGRAM_2']),
                    CStringHelper::toWin($item['TELEGRAM_3'])
                ];
            }
            foreach($places as $place) {
                fputcsv($buffer, $place, ';');
            }

            fclose($buffer);
        }
        return $data;
    }

    public static function scanDir($path)
    {
        if ($path[mb_strlen($path) - 1] != '/') {
            $path .= '/';
        }

        $files = array();
        $dh = opendir($path);
        while (false !== ($file = readdir($dh))) {
            if ($file != '.' && $file != '..' && !is_dir($path.$file) && $file[0] != '.') {
                $files[] = $file;
            }
        }

        closedir($dh);
        return $files;
    }

    /**
     * Метод для формирования CSV из данных парсера по заведениям
     * @param $fileName
     */
    public function parseFile($fileName)
    {

        $companies = [];

        $buffer = fopen(str_replace('.csv', '', $fileName) . '_formatted.csv', 'w');


        foreach($companies as $company) {
            fputcsv($buffer, $company, ';');
        }
        fclose($buffer);
    }

    public static function convertString($string)
    {
        return iconv('utf-8//IGNORE', 'windows-1251//IGNORE', $string);
    }
}

$parser = new GisCSVLoader();
Logger::print($parser->parseDir($_SERVER['DOCUMENT_ROOT'] . '/gis/'));
echo 'Время выполнения: '.round(microtime(true) - $start, 4).' сек.';