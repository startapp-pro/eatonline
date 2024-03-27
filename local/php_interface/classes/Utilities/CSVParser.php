<?php

use Bitrix\Iblock\ElementTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;


/**
 * Class CSVParser
 * Парсер CSV файлов
 */
class CSVParser extends CParser
{
    private $fileName;
    private $fileData = [];
    private $VK_API;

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
        43 => '',                // Telegram 1
        44 => '',                // Telegram 2
        45 => '',                // Telegram 3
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

    private static $placeTypes = [
        'фаст' => 24,
        'кафе' => 25,
        'клуб' => 26,
        'пицц' => 27,
        'ресторан' => 28,
        'суши' => 29,
        'бар' => 45,
        'магаз' => 38,
        'кофе' => 52,
        'бистро' => 54,
        'маркет' => 55,
        'бург' => 57,
        'лавка' => 58,
        'вода' => 39,
        'пекар' => 43,
        'хозяйство' => 46,
        'шашлы' => 48,
        'закусоч' => 49,
        'столов' => 56,
        'паб' => 60,
        'сувлачн' => 63,
        'чайхан' => 64,
        'дост' => 70,
    ];

    public static $placeMarkersAbbreviated = [
         'пицц' => 4583,
         'каф' => 4582,
         'суш' => 4584,
         'чай' => 4585,
         'шашл' => 4586,
         'кита' => 4587,
         'фаст' => 4588,
         // 'клуб' => 4589,
         'рест' => 4590,
         // 'молочный' => 4621,
         'продукт' => 4626,
         'вод' => 4763,
         'пекар' => 5052,
         'детск' => 5067,
         'пив' => 5350,
         'рак' => 6007,
         'кальян' => 6837,
         'карао' => 7679,
         'мяс' => 10568,
         'слад' => 10569,
         'цвето' => 10648
    ];

    /**
     * Авторизация для парсинга ВК. @todo Убрать отсюда!
     */
    private static $VK_APP_ID = 51798077;
    private static $VK_PRIVATE_KEY = 'CAC3FXAXYGSdVamu8ih0';
    private static $VK_TOKEN = 'd38b3d2ad38b3d2ad38b3d2a6bd09d5d17dd38bd38b3d2ab6d7fe936bcd89c8b1865dcb';

    public static $placeMarkerID = 4583; // тип маркера заведения (по умолчанию пиццерия, ID = 4583)

    /**
     * CSVParser constructor.
     * @param $fileName
     */
    public function __construct($fileName)
    {
        parent::__construct();
        $this->fileName = $fileName;
        if ($handle = fopen($this->fileName, 'r')) {
            $row = 0;
            while ($data = fgetcsv($handle, 1000, ',')) {

                for ($i = 0; $i < count($data); $i++) {
                    $this->fileData[$row][$this->columnHandlers[$i]] = $data[$i];
                }
                $row++;
            }
            fclose($handle);
        }

        try {
            $this->VK_API = new VK(CSVParser::$VK_APP_ID, CSVParser::$VK_PRIVATE_KEY, CSVParser::$VK_TOKEN);
        } catch (VKException $e) {
            CEnvironment::log('VK_API_ERROR', $e->getMessage(), 'VKAPIERRORS.log');
        }
    }

    /**
     * Инициализватор парсера
     */
    public function initParsing()
    {
        Logger::consoleLog('CSVParser has been initiated' . PHP_EOL);

        $items = $this->showItemsArray();

        $placesCities = CCity::getInstance()->getAllCities(); // Города (разделы) из ИБ "Заведения"
        $parserCities = $this->getAllSections(); // Города (разделы) из ИБ "Парсер"
        $placesByCities = CPlace::getInstance()->getAllPlaces();
        $parserItemsByCities = $this->getAllElementsBySections();

        foreach ($items as $number => $item) {

            if ($number == 0 || empty($item['CITY'])) continue; // Первая строка - названия полей. Так же если не указан город - строку пропускаем

            $arCity = [];
            $placeData = [];

            // Ищем город, если нет - добавляем новый
            foreach ($placesCities as $city) { // Ищем среди существующих городов по названию
                if (strtolower($item['CITY']) == strtolower($city['NAME'])) {
                    $arCity = $city;
                }
            }

            if (empty($arCity) ) {
                $newCityFields = [
                    'ACTIVE' => 'N',
                    'IBLOCK_ID' => CPlace::$iBlockId,
                    'NAME' => $item['CITY'],
                    'CODE' => CStringHelper::translit($item['CITY'])
                ];
                $newCityFields['ID'] = CPlace::getInstance()->addSection($newCityFields);
                $placesCities[] = $arCity = $newCityFields;
            }

            // Формируем уникальный сивольный код из имени и адреса для избежания дублирования, и сверяем с данными из базы
            $placeData['CODE'] = strtolower(CStringHelper::translit(trim($item['NAME'])) . '_' . CStringHelper::translit(trim($item['ADDRESS'])));
            foreach ($placesByCities[$arCity['ID']] as $place) {
                if ($place['CODE'] == $placeData['CODE']) {
                    Logger::consoleLog(sprintf('Place with code "%s" already exist in city "%s" (ID: %s)%s', $placeData['CODE'], $arCity['CODE'], $place['ID'], PHP_EOL));
                    continue(2);
                }
            }

            // Составление расписания
            preg_match_all("/([а-яё]{2}):\s(\d{2}:\d{2}-\d{2}:\d{2})/i", strtolower($item['SCHEDULE']), $scheduleMatches);
            for ($i = 0; $i < 7; $i++) {
                if (preg_match('/([а-я]{2})/', $scheduleMatches[1][$i])) {
                    // Запись времени работы в старое поле
                    if (!$placeData['PLACE_WORK_TIME_TEXT']) {
                        preg_match('/(\d{2}):\d{2}-(\d{2}):\d{2}/i', $scheduleMatches[2][$i], $workHours);
                        $placeData['PLACE_WORK_TIME_TEXT'] = sprintf('С %s:00 до %s:00', $workHours[1], $workHours[2]);
                        $placeData['PLACE_OPEN_HOUR'] = $workHours[1];
                        $placeData['PLACE_CLOSE_HOUR'] = $workHours[2];
                    }
                    $placeData['SCHEDULE'][$i]['VALUE'] = $scheduleMatches[2][$i];
                    $placeData['SCHEDULE'][$i]['DESCRIPTION'] = sprintf('%s.', $scheduleMatches[1][$i]);
                }
            }

            // Обход типов заведения
            $categories = explode('; ', strtolower($item['CATEGORIES']));
            foreach ($categories as $category) {

                // Утсновка типов заведения
                foreach (CSVParser::$placeTypes as $abbreviatedCategoryName => $placeType) {
                    if (strpos($category, $abbreviatedCategoryName) !== false) {
                        $placeData['PLACE_TYPES'][] = $placeType;
                    }
                }

                // Выборка маркеров заведения
                foreach (CSVParser::$placeMarkersAbbreviated as $abbreviatedMarker => $markerID) {
                    if (strpos($category, $abbreviatedMarker) !== false) {
                        $placeData['PLACE_MARKER'][] = $markerID;
                    }
                }
            }

            $placeData['PLACE_MARKER'] = $placeData['PLACE_MARKER'][array_rand($placeData['PLACE_MARKER'])];

            if (preg_match('/(\d+)/', $item['WHATSAPP_1'], $matches)) {
                $placeData['WHATSAPP'] = $matches[1];
            }

            if (preg_match('/(\d+)/', $item['PHONE_1'], $matches)) {
                $placeData['PHONE'] = $matches[1];
            }

            if (preg_match('/(\d+)/', $item['PHONE_2'], $matches)) {
                $placeData['ADDITION_PHONES'] = $matches[1];
            }

            if (preg_match('/(\d+)/', $item['PHONE_3'], $matches)) {
                $placeData['ADDITION_PHONES'] = sprintf('%s\n%s', $placeData['ADDITION_PHONES'], $matches[1]);
            }

            if (preg_match('/^([A-Z0-9._%+-]+@[A-Z0-9-]+.+.[A-Z]{2,4})$/i', $item['EMAIL_1'], $matches)) {
                $placeData['EMAIL'] = $matches[1];
            }

            // Если существует группа, подтягиваем из нее картинку
            if ($item['VK_1']) {
                preg_match('/^(https:\/\/vk\.com\/)(.+)$/i', $item['VK_1'], $matches);

                $response = $this->VK_API->api('groups.getById', [
                    'group_id' => $matches[2],
                    'fields' => 'cover',
                    'v' => 5.81
                ]);

                $placeData['COVER'] = CFile::MakeFileArray($response['response'][0]['photo_200']);

                if ($placeCover = $response['response'][0]['cover']['images'][4]['url']) {
                    $placeData['DETAIL_PICTURE'] = CFile::MakeFileArray($placeCover);
                    unset($placeCover); // Чтобы картинки не было на следующей итерации
                }
            }

            $newPlaceFields = [
                'IBLOCK_ID' => CPlace::$iBlockId,
                'IBLOCK_SECTION_ID' => $arCity ? $arCity['ID'] : false,
                'CODE' => $placeData['CODE'],
                'ACTIVE' => 'N',
                'NAME' => trim($item['NAME']),
                'DETAIL_TEXT' => trim($item['DESCRIPTION']),
                'DETAIL_PICTURE' => $placeData['DETAIL_PICTURE'],
                'PROPERTY_VALUES' => [
                    // 'PLACE_WITHOUT_ONLINE' => 74,
                    'PLACE_ADRESS' => $item['ADDRESS'],
                    'PLACE_WORK_TIME' => $placeData['SCHEDULE'],
                    'PLACE_WORK_TIME_TEXT' => $placeData['PLACE_WORK_TIME_TEXT'],
                    'PLACE_OPEN_HOUR' => $placeData['PLACE_OPEN_HOUR'],
                    'PLACE_CLOSE_HOUR' => $placeData['PLACE_CLOSE_HOUR'],
                    'PLACE_ON_MAP' => [sprintf('%s,%s', $item['LATITUDE'], $item['LONGITUDE'])],
                    'PLACE_MAP_MARKER' => self::$placeMarkerID,
                    'PLACE_TYPE' => $placeData['PLACE_TYPES'],
                    'PLACE_ADMIN_WHATSAPP' => $placeData['WHATSAPP'],
                    'PLACE_ADMIN_PHONES' => $placeData['PHONE'],
                    'PLACE_DOP_PHONES' => $placeData['ADDITION_PHONES'],
                    'PLACE_ADMIN_EMAIL' => $placeData['EMAIL'],
                    'PLACE_LOGO' => $placeData['COVER'] ? $placeData['COVER'] : ''
                ]
            ];

            $newPlaceFields['ID'] = CPlace::getInstance()->addElement($newPlaceFields);

            if ($newPlaceFields['ID']) {
                $placesByCities[$arCity['ID']][$newPlaceFields['ID']] = $newPlaceFields;
                Logger::consoleLog(sprintf('Place %s (ID: %s) has been added%s', $newPlaceFields['CODE'], $newPlaceFields['ID'], PHP_EOL));
            } else {
                Logger::consoleLog(sprintf('Error of addition place %s%s', $newPlaceFields['CODE'], PHP_EOL));
            }

            // Если у заведения есть сайт - создаём запись для хранения настроек парсера
            if ($item['SITE_1']) {

                $parserItemID = false;
                $parserCityID = false;

                foreach ($parserItemsByCities as $cityID => $parserItems) {
                    // Проверяем - есть ли город в ИБ "Парсер"
                    if ($parserCities[$cityID]['NAME'] == $arCity['NAME']) {

                        $parserCityID = $cityID;

                        foreach ($parserItems as $id => $parserItem) {
                            // Проверяем - есть ли настройки парсера для указанного заведения
                            if (strpos($parserItem['CODE'], $placeData['CODE']) > 0) {
                                $parserItemID = $parserItem['ID'];
                                break;
                            }
                        }
                        break; // Заканчиваем перебор, если обошли нужный город
                    }
                }

                if (empty($parserItemID)) {
                    if (!$parserCityID) {
                        $parserSectionFields = [
                            'IBLOCK_ID' => CParser::$iBlockId,
                            'ACTIVE' => 'Y',
                            'NAME' => $arCity['NAME'],
                            'CODE' => CStringHelper::translit($arCity['NAME']),
                        ];


                        $parserCityID = $parserSectionFields['ID'] = CParser::getInstance()->addSection($parserSectionFields);

                        if ($parserCityID) {
                            $parserCities[$parserCityID] = $parserSectionFields;
                            Logger::consoleLog(sprintf('Section for parser "%s" params has been added (ID: %s)%s', $parserSectionFields['CODE'], $parserSectionFields['ID'], PHP_EOL));
                        } else {
                            Logger::consoleLog(sprintf('Error of addition section for parser params %s%s', $parserSectionFields['CODE'], PHP_EOL));
                        }
                    }
                    $arParserItemFields = [
                        'IBLOCK_ID' => CParser::$iBlockId,
                        'IBLOCK_SECTION_ID' => $parserCityID ? $parserCityID : false,
                        'CODE' => 'p_' . $newPlaceFields['CODE'],
                        'NAME' => trim($item['NAME']),
                        'PROPERTY_VALUES' => [
                            'PLACE' => $newPlaceFields['ID'],
                            'URL' => $item['SITE_1'],
                            'GO_TO_CATEGORIES' => 76, // Код свойства GO_TO_CATEGORIES: true
                            'GO_TO_DISHES' => 77 // Код свойства GO_TO_DISHES: true
                        ]
                    ];
                    $arParserItemFields['ID'] = CParser::getInstance()->addPlaceParsingOption($arParserItemFields);

                    if ($arParserItemFields['ID']) {
                        $parserItemsByCities[$parserCityID][$arParserItemFields['ID']] = $arParserItemFields;
                        Logger::consoleLog(sprintf('Parser params has been added %s (ID: %s)%s', $arParserItemFields['CODE'], $arParserItemFields['ID'], PHP_EOL));
                    } else {
                        Logger::consoleLog(sprintf('Error of addition parser params: %s%s', $arParserItemFields['CODE'], PHP_EOL));
                    }
                }
            }
        }
    }

    /**
     * Скрипт для формирования списка заведений с полями Имя-телефон для рассылки
     */
    public function parseToFile()
    {
        Logger::consoleLog('CSVParser has been initiated' . PHP_EOL);

        $items = $this->showItemsArray();
        $places = [];

        $buffer = fopen($this->fileName . '_rewrited.csv', 'w');
        $i = 0;

        foreach ($items as $number => $item) {

            if ($number == 0) continue; // Первая строка - названия полей
            $phones = [];

            if (preg_match('/(\d+)/', $item['WHATSAPP_1'], $matches)) {
                $phones['WHATSAPP_1'] = $matches[1];
            }

            if (preg_match('/(\d+)/', $item['WHATSAPP_2'], $matches)) {
                $phones['WHATSAPP_2'] = $matches[1];
            }

            if (preg_match('/(\d+)/', $item['WHATSAPP_3'], $matches)) {
                $phones['WHATSAPP_3'] = $matches[1];
            }

            if (preg_match('/(\d+)/', $item['PHONE_1'], $matches)) {
                $phones['PHONE_1'] = $matches[1];
            }

            if (preg_match('/(\d+)/', $item['PHONE_2'], $matches)) {
                $phones['PHONE_2'] = $matches[1];
            }

            if (preg_match('/(\d+)/', $item['PHONE_3'], $matches)) {
                $phones['PHONE_3'] = $matches[1];
            }

            $phones = array_unique($phones);

            foreach ($phones as $phoneType => $phone) {
                $places[] = [
                    'NUM' => ++$i,
                    'NAME' => CStringHelper::toUTF(trim($item['NAME'])),
//                    'ADDRESS' => $item['ADDRESS'],
                    'PHONE' => $phone,
//                    'TYPE' => $phoneType
                ];
            }
        }

        foreach($places as $place) {
            fputcsv($buffer, $place, ';');
        }
        fclose($buffer);
    }

    /**
     * Метод для формирования CSV из данных парсера по компаниям такси
     */
    public function parseTaxi()
    {
        $items = $this->showItemsArray();
        $companies = [];

        $buffer = fopen($this->fileName . '_rewrited.csv', 'w');

        $companies[] = [
            'Наименование',
            'Описание',
            'Рубрики',
            'Адрес',
            'Комментарий к адресу',
            'Почтовый индекс',
            'Микрорайон',
            'Район',
            'Город',
            'Округ',
            'Регион',
            'Страна',
            'Часы работы',
            'Часовой пояс',
            'Рейтинг',
            'Количество отзывов',
            'Телефон 1',
            'Телефон 2',
            'Телефон 3',
            'E-mail 1',
            'E-mail 2',
            'E-mail 3',
            'Веб-сайт 1',
            'Веб-сайт 2',
            'Веб-сайт 3',
        ];
        foreach ($items as $number => $item) {

            if ($number == 0) continue; // Первая строка - названия полей
            $companies[] = [
                0 => CStringHelper::toWin(trim($item['NAME'])),
                1 => CStringHelper::toWin(trim($item['DESCRIPTION'])),
                2 => CStringHelper::toWin(trim($item['CATEGORIES'])),
                3 => CStringHelper::toWin(trim($item['ADDRESS'])),
                4 => CStringHelper::toWin(trim($item['ADDRESS_COMMENT'])),
                5 => CStringHelper::toWin($item['POSTAL_CODE']),
                6 => CStringHelper::toWin(trim($item['MICRO_DISTRICT'])),
                7 => CStringHelper::toWin(trim($item['DISTRICT'])),
                8 => CStringHelper::toWin(trim($item['CITY'])),
                9 => CStringHelper::toWin(trim($item['NEIGHBOURHOOD'])),
                10 => CStringHelper::toWin(trim($item['REGION'])),
                11 => CStringHelper::toWin(trim($item['COUNTRY'])),
                12 => CStringHelper::toWin($item['SCHEDULE']),
                13 => CStringHelper::toWin($item['TIME_ZONE']),
                14 => CStringHelper::toWin(strval($item['RANK'])),
                15 => CStringHelper::toWin($item['FEEDBACKS_COUNT']),
                16 => CStringHelper::toWin($item['PHONE_1']),
                17 => CStringHelper::toWin($item['PHONE_2']),
                18 => CStringHelper::toWin($item['PHONE_3']),
                19 => CStringHelper::toWin($item['EMAIL_1']),
                20 => CStringHelper::toWin($item['EMAIL_2']),
                21 => CStringHelper::toWin($item['EMAIL_3']),
                22 => CStringHelper::toWin($item['SITE_1']),
                23 => CStringHelper::toWin($item['SITE_2']),
                24 => CStringHelper::toWin($item['SITE_3']),
            ];
        }

        foreach($companies as $company) {
            fputcsv($buffer, $company, ';');
        }
        fclose($buffer);
    }

    /**
     * Облегченная выборка всех элементов для парсера
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getAllElementsBySections()
    {
        $arResult = [];
        $arItems = ElementTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'IBLOCK_SECTION_ID'],
            'filter' => ['IBLOCK_ID' => self::$iBlockId]
        ])->fetchAll();

        foreach ($arItems as $arItem) {
            $arResult[$arItem['IBLOCK_SECTION_ID']][] = $arItem;
        }

        return $arResult;
    }

    public function changePlaceType($newPlaceType)
    {
        $this::$placeMarkerID = $newPlaceType;
    }

    /**
     * Формирует вывод в виде таблицы
     */
    public function showTable()
    {
        if ($this->fileData) {
            echo '<table style="border: #000">';
            foreach ($this->fileData as $rowNumber => $row) {

                $cols = sprintf("<td>$rowNumber</td>");

                foreach ($row as $col) {
                    $cols .= self::createCol($col);
                }

                echo self::createRow($cols);
            }
            echo '</table>';
        }
    }

    /**
     * Возвращает полученный массив
     * @return array
     */
    public function showItemsArray()
    {
        return $this->fileData;
    }

    /**
     * Парсит CSV файл
     * @param $fileName
     */
    public static function parseFile($fileName)
    {
        $row = 0;
        if ($handle = fopen($fileName, 'r')) {
            echo '<table style="border: #000">';
            while ($data = fgetcsv($handle, 1000, ',')) {

                $cols = sprintf("<td>$row</td>");

                for ($i = 0; $i < count($data); $i++) {
                    $cols .= self::createCol($data[$i]);
                }

                echo self::createRow($cols);

                $row++;
            }
            fclose($handle);
            echo '</table>';
        }
    }

    /**
     * Возвращает строку таблицы
     * @param $string
     * @return string
     */
    public static function createRow($string)
    {
        return sprintf('<tr>%s</tr>', $string);
    }

    /**
     * Возвращает колонку таблицы
     * @param $string
     * @return string
     */
    public static function createCol($string)
    {
        return sprintf('<td>%s</td>', $string);
    }

    public function deleteFile()
    {
        unlink($this->fileName);
    }
}