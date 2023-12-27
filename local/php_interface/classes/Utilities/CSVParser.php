<?php


/**
 * Class CSVParser
 * Парсер CSV файлов
 */
class CSVParser extends CParser
{
    public $fileData = [];

    /**
     * Авторизация для парсинга ВК. @todo Убрать отсюда!
     * @var int
     */
    public static $VK_APP_ID = 51798077;
    public static $VK_PRIVATE_KEY = 'CAC3FXAXYGSdVamu8ih0';
    public static $VK_TOKEN = 'd38b3d2ad38b3d2ad38b3d2a6bd09d5d17dd38bd38b3d2ab6d7fe936bcd89c8b1865dcb';
    private $fileName;

    /**
     * Тип маркера на карте - сущности ИБ "Маркеры"
     */
    const MARKER_TYPE = 4583; // Пиццерии
    // Кафе 4582
    // Суши 4584
    // Чайная 4585
    // Шашлычная 4586
    // Китайская 4587
    // Фаст-фуд 4588
    // Клуб 4589
    // ресторан 4590
    // Молочный 4621
    // Продуктовый 4626
    // Вода 4763
    // Пекарня 5052
    // Детское 5067
    // Пивная 5350
    // раки 6007
    // Кальянная 6837
    // Караоке 7679 (???)
    // Мясная 10568
    // Сладости 10569
    // Цветочный 10648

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
        13 => '',                // Часовой пояс
        14 => 'RANK',            // Рейтинг
        15 => '',                // Количество отзывов
        16 => 'PHONE_1',         // Телефон 1
        17 => 'PHONE_2',         // Телефон 2
        18 => 'PHONE_3',         // Телефон 3
        19 => 'EMAIL_1',         // Почтовый ящик 1
        20 => 'EMAIL_2',         // Почтовый ящик 2
        21 => 'EMAIL_3',         // Почтовый ящик 3
        22 => 'SITE_1',          // Сайт 1
        23 => '',                // Сайт 2
        24 => '',                // Сайт 3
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

    public static $placeTypes = [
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

    private $VK_API;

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
     * @param $cityID
     */
    public function initParsing($cityID)
    {
        Logger::print('CSVParser has been initiated');
        $items = $this->showItemsArray();
        // CSVParser::parseFile($fileDir);

        $parserItems = CParser::getInstance()->getElementsByFilter();
        $parserSections = CParser::getInstance()->getCities();

        $city = CCity::getInstance()->searchCity($cityID);

        $places = CPlace::getInstance()->getPlaces([
            'IBLOCK_SECTION_ID' => $city['ID']
        ]);

        foreach ($items as $number => $item) {

            if ($number == 0) continue; // Первая строка - названия полей

            foreach ($places as $place) {
                if ($place['NAME'] == $item['NAME']) {
                    Logger::print(sprintf('Заведение с именем "%s" в городе "%s" уже существует (ID: %s)', $item['NAME'], $city['NAME'], $place['ID']), 'yellow');
                    continue(2);
                }
            }

            $placeData = [];

            if ($city) {

                // @todo Вынести в метод checkParserSection($idemID)
                foreach ($parserSections as $id => $parserSection) {
                    // Проверка на существование для избежания дубликатов
                    if ($parserSection['NAME'] == $city['NAME']) {
                        $sectionID = $id;
                        break;
                    }
                }
                if (empty($sectionID)) {
                    $arFields = [
                        'ACTIVE' => 'Y',
                        'IBLOCK_ID' => CParser::$iBlockId,
                        'NAME' => $city['NAME'],
                        'CODE' => CStringHelper::translit($city['CODE'])
                    ];
                    $sectionID = CParser::getInstance()->addSection($arFields);
                    $parserSections[$sectionID] = $arFields;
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

                // Типы заведения
                $categories = explode('; ', strtolower($item['CATEGORIES']));
                foreach ($categories as $category) {
                    foreach (CSVParser::$placeTypes as $abbreviatedName => $placeType) {
                        if (strpos($category, $abbreviatedName) !== false) {
                            $placeData['PLACE_TYPES'][] = $placeType;
                        }
                    }
                }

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

                $placeData['CODE'] = strtolower(CStringHelper::translit($item['NAME']));

                $placeID = CPlace::getInstance()->addElement([
                    'IBLOCK_ID' => CPlace::$iBlockId,
                    'IBLOCK_SECTION_ID' => $city ? $city['ID'] : false,
                    'CODE' => $placeData['CODE'],
                    'ACTIVE' => 'N',
                    'NAME' => $item['NAME'],
                    'DETAIL_TEXT' => $item['DESCRIPTION'],
                    'DETAIL_PICTURE' => $placeData['DETAIL_PICTURE'],
                    'PROPERTY_VALUES' => [
                        'PLACE_WITHOUT_ONLINE' => 74,
                        'PLACE_ADRESS' => $item['ADDRESS'],
                        'PLACE_WORK_TIME' => $placeData['SCHEDULE'],
                        'PLACE_WORK_TIME_TEXT' => $placeData['PLACE_WORK_TIME_TEXT'],
                        'PLACE_OPEN_HOUR' => $placeData['PLACE_OPEN_HOUR'],
                        'PLACE_CLOSE_HOUR' => $placeData['PLACE_CLOSE_HOUR'],
                        'PLACE_ON_MAP' => [sprintf('%s,%s', $item['LATITUDE'], $item['LONGITUDE'])],
                        'PLACE_MAP_MARKER' => CSVParser::MARKER_TYPE,
                        'PLACE_TYPE' => $placeData['PLACE_TYPES'],
                        'PLACE_ADMIN_WHATSAPP' => $placeData['WHATSAPP'],
                        'PLACE_ADMIN_PHONES' => $placeData['PHONE'],
                        'PLACE_DOP_PHONES' => $placeData['ADDITION_PHONES'],
                        'PLACE_ADMIN_EMAIL' => $placeData['EMAIL'],
                        'PLACE_LOGO' => $placeData['COVER'] ? $placeData['COVER'] : ''
                    ]
                ]);

                if ($placeID) {
                    Logger::print(sprintf('Заведение %s (ID: %s) добавлено', $item['NAME'], $placeID));
                } else {
                    Logger::print(sprintf('Ошбка добавления заведения %s', $item['NAME']), 'red');
                }

                // Если у заведения есть сайт - создаём запись для хранения настроек парсера
                if ($item['SITE_1']) {
                    // @todo Вынести в метод checkParserItem($idemID)
                    $isItemExist = false;
                    foreach ($parserItems as $id => $parserItem) {
                        // Проверка на существование для избежания дубликатов
                        if (strpos($parserItem['CODE'], $placeData['CODE']) > 0) {
                            $isItemExist = true;
                            break;
                        }
                    }
                    if (empty($isItemExist)) {
                        $arFields = [
                            'IBLOCK_ID' => CParser::$iBlockId,
                            'IBLOCK_SECTION_ID' => $sectionID ? $sectionID : false,
                            'CODE' => strtolower(CStringHelper::translit('p_' . $item['NAME'])),
                            'NAME' => $item['NAME'],
                            'PROPERTY_VALUES' => [
                                'PLACE' => $placeID,
                                'URL' => $item['SITE_1'],
                                'GO_TO_CATEGORIES' => 76, // Код свойства GO_TO_CATEGORIES: true
                                'GO_TO_DISHES' => 77 // Код свойства GO_TO_DISHES: true
                            ]
                        ];
                        $parserEntityID = CParser::getInstance()->addPlaceParsingOption($arFields);
                        $parserItems[$parserEntityID] = $arFields;

                        if ($parserEntityID) {
                            Logger::print(sprintf('Добавлены параметры парсера для заведения %s (ID: %s)', $item['NAME'], $parserEntityID));
                        } else {
                            Logger::print(sprintf('Ошибка формирования параметров для заведения: %s', $item['NAME']), 'red');
                        }
                    }
                }
            } else {
                Logger::print(sprintf('Город %s не найден!', $item['CITY']), 'red');
            }
        }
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