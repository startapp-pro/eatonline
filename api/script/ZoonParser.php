<?php

if (empty($_SERVER['DOCUMENT_ROOT'])) {
    // Для запуска из консоли
    $_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../');
    require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
} else {
    require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
}

$start = microtime(true);
class ZoonParser
{
    private $url = 'https://zoon.ru/';
    private $dom;
    private $fileName;

    private function _getContents($url)
    {
        // Для имитации браузера
        $headers = [
            'GET ' . $url . ' HTTP/1.1',
            "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.9",
            "Accept-Encoding: gzip, deflate",
            "Accept-Language: ru-RU,ru;q=0.9,en-US;q=0.8,en;q=0.7",
            "Host: domofond.ru",
            "Referer: domofond.ru",
            "Upgrade-Insecure-Requests: 1",
            'User-Agent: Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.45 Safari/537.36',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_ENCODING, 'gzip');
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }

    function __construct($url)
    {
        $this->dom = phpQuery::newDocument(file_get_contents($url));
        $this->fileName = $_SERVER['DOCUMENT_ROOT'] . '/local/parser/zoonPlaces.csv';
    }

    /**
     * Возвращает длину файла
     * @param $dir
     * @return int
     */
    private static function getFileLen($dir)
    {
        if(file_exists($dir)) {
            $file_arr = file($dir);
            return count($file_arr);
        }
        return false;
    }

    public function getCities()
    {

    }

    public function parseZoon($cityNum)
    {
        $blackList = [
            'Москва',
            'Санкт-петербург'
        ];
        $placesOnPage = 30;
        $cities = $this->getItemsByRule('.js-city-select-suggest-results li a');
        $iterator = 1;

        if ($city = $cities[$cityNum]) {

            if (in_array($city['name'], $blackList)) Logger::dump('Город в стоп-листе');
            Logger::dump($city['name'], false);

            $cityPage = phpQuery::newDocument($this->_getContents($city['link'] . 'restaurants/'));
            $cityPlaces = $cityPage->find('.js-results-item');

            // Находим на странице количество заведений
            $placesCount = preg_replace('/[^\d]/', '', $cityPage->find('.js-place-count')->text());

            // Считаем количество страниц
            $pagesCount = intval($placesCount) / $placesOnPage; // ;
            Logger::dump($placesCount,false);
            Logger::dump($pagesCount,false);

            // Проверяем - сколько уже есть заведений в файле
            if ($currentPlace = self::getFileLen($this->fileName)) {
                $currentPage = floor($currentPlace / $placesOnPage); // Последняя страница, на которой остановились
                $checkedPlaces = ($currentPlace % $placesOnPage) - 1; // Уже записанные заведения
                $buffer = fopen($_SERVER['DOCUMENT_ROOT'] . '/local/parser/ZOON/' . $city['name'] . '.csv', 'a');
            } else {
                $currentPlace = $currentPage = 1; // Первая страница уже открыта
                $buffer = fopen($_SERVER['DOCUMENT_ROOT'] . '/local/parser/ZOON/' . $city['name'] . '.csv', 'a');
                fputcsv($buffer, ['Город', "Название", "Адрес", "Телефон", "Ссылка", "Страница"], ';');
            }
            Logger::dump($currentPlace,false);
            while ($currentPage <= $pagesCount) {
                Logger::dump('PAGE: '. $currentPage,false);
                if ($currentPage > 1) {
                    $cityPage = phpQuery::newDocument($this->_getContents(sprintf('%srestaurants/page-%s/', $city['link'], $currentPage)));
                    $cityPlaces = $cityPage->find('.js-results-item');
                }
                $html = $cityPlaces->html();
                if (!empty($html)) {
                    foreach ($cityPlaces as $i => $row) {

                        // Если у нас есть уже записанные заведения - пропускаем их
                        if ($checkedPlaces > 0) {
                            $checkedPlaces--;
                            continue;
                        }

                        $ent = pq($row);
                        $phone = self::convertString($ent->find('.js-phone-number')->attr('href'));
                        $link = $ent->find('.title-link.js-item-url');
                        $place = [
                            'city' => ucfirst(strtolower($city['name'])),
                            'name' => trim(ucfirst(strtolower(self::convertString($link->text())))),
                            'address' => trim(strtolower(self::convertString($ent->find('.address')->text()))),
                            'phone' => preg_replace('/[^\d]/', '', $phone),
                            'link' => $link->attr('href'),
                            'page' => $currentPage,
                        ];
                        Logger::dump($currentPlace . ', ' . $place['name'],false);
                        $data[] = $place;
                        fputcsv($buffer, $place, ';');
                        $currentPlace++;
                        if ($currentPlace % $placesOnPage == 0) $currentPage++;
                    }
                } else {
                    break;
                }
                sleep(0.1);
                if ($iterator++ >= 5) die();
            }
        }

        fclose($buffer);
        return $data;
    }

    public function parsePlacesByPages($cityN, $pageN)
    {
//        $cities = [
//            'ekb',
//            'kazan',
//            'ekb/gorod-kamensk-uralskij',
//            'ekb/gorod-pervouralsk',
//            'ekb/gorod-beryozovskij',
//            'ekb/gorod-verhnyaya_pyshma',
//            'nn',
//            'chelyabinsk',
//            'samara',
//            'omsk',
//            'rostov',
//            'ufa',
//            'krasnoyarsk',
//            'sochi',
//        ];
//
//        $cityNames = [
//            'ekb' => "Екатеринбург",
//            'kazan' => "Казань",
//            'ekb/gorod-kamensk-uralskij' => "Каменск-Уральский",
//            'ekb/gorod-pervouralsk' => "Первоуральск",
//            'ekb/gorod-beryozovskij' => "Берёзовский",
//            'ekb/gorod-verhnyaya_pyshma' => "Верхняя Пышмаа",
//            'nn' => "Нижний Новгород",
//            'chelyabinsk' => "Челябинск",
//            'samara' => "Самара",
//            'omsk' => "Омск",
//            'rostov' => "Ростов",
//            'ufa' => "Уфа",
//            'krasnoyarsk' => "Красноярск",
//            'sochi' => "Сочи",
//        ];

        $cities = $this->getItemsByRule('.js-city-select-suggest-results li a');

        if ($city = $cities[$cityN]) {
            Logger::dump('CITY: ' . $city['name'],false);

            $buffer = fopen($_SERVER['DOCUMENT_ROOT'] . '/local/parser/ZOON/' . $city['name'] . $pageN . '.csv' , 'a');
            fputcsv($buffer, ['Город', "Название", "Адрес", "Телефон", "Ссылка", "Страница"], ';');
            $cityPage = phpQuery::newDocument($this->_getContents($city['link'] . 'restaurants/page-' . $pageN));
            $cityPlaces = $cityPage->find('.js-results-item');

            foreach ($cityPlaces as $i => $row) {

                $ent = pq($row);
                $phone = self::convertString($ent->find('.js-phone-number')->attr('href'));
                $link = $ent->find('.title-link.js-item-url');
                $place = [
                    'city' => ucfirst(strtolower($city['name'])),
                    'name' => trim(ucfirst(strtolower(self::convertString($link->text())))),
                    'address' => trim(strtolower(self::convertString($ent->find('.address')->text()))),
                    'phone' => preg_replace('/[^\d]/', '', $phone),
                    'link' => $link->attr('href'),
                    'page' => $pageN,
                ];
                $data[] = $place;
                fputcsv($buffer, $place, ';');
                Logger::dump('ADDED: ' . $place['name'], false);
            }
            fclose($buffer);
        }
        return $data;
    }

    public static function getAllFiles($dir, &$results = []){
        $files = scandir($dir);
        foreach($files as $key => $value){
            $path = realpath($dir.DIRECTORY_SEPARATOR.$value);
            if(!is_dir($path)) {
                $results[] = $path;
            }elseif($value != "." && $value != ".."){
                self::getAllFiles($path, $results);
                $results[] = $path;
            }
        }

        return $results;
    }

    public function parsePages()
    {
        $pages = self::getAllFiles($_SERVER['DOCUMENT_ROOT'] . '/local/parser/pages/');

        foreach ($pages as $page) {
            $cityName = self::convertString(basename($page, '.html'));
            $buffer = fopen($_SERVER['DOCUMENT_ROOT'] . '/local/parser/ZOON/' . $cityName . 'G.csv' , 'a');
            $dom = phpQuery::newDocument(file_get_contents($page));
            $cityPlaces = $dom->find('.js-results-item');

            foreach ($cityPlaces as $i => $row) {
                $ent = pq($row);
                $phone = self::convertString($ent->find('.js-phone-number')->attr('href'));
                $link = $ent->find('.title-link.js-item-url');
                $place = [
                    'city' => ucfirst(strtolower($cityName)),
                    'name' => trim(ucfirst(strtolower(self::convertString($link->text())))),
                    'address' => trim(strtolower(self::convertString($ent->find('.address')->text()))),
                    'phone' => preg_replace('/[^\d]/', '', $phone),
                    'link' => $link->attr('href'),
                ];
                $data[] = $place;
                fputcsv($buffer, $place, ';');
                Logger::dump('ADDED: ' . $place['name'], false);
            }
        }
        return $data;
    }

    private function getItemsByRule($rule)
    {
        $data = [];
        $entry = $this->dom->find($rule);
        foreach ($entry as $i => $row) {
            $ent = pq($row);
            $data[$i]['name'] = ucfirst(strtolower(self::convertString($ent->text())));
            $data[$i]['link'] = $ent->attr('href');
        }
        return $data;
    }

    public static function convertString($string)
    {
        return iconv('utf-8//IGNORE', 'windows-1251//IGNORE', $string);
    }

    public function insertIntoDB($dir)
    {
        $files = self::getAllFiles($dir);
        $placesCities = CCity::getInstance()->getAllCities(); // Города (разделы) из ИБ "Заведения"

        foreach ($files as $file) {
            $cityName = self::convertString(pathinfo($file)['filename']);

            // Ищем город, если нет - добавляем новый
            foreach ($placesCities as $city) { // Ищем среди существующих городов по названию
                if (strtolower($cityName) == strtolower($city['NAME'])) {
                    $arCity = $city;
                }
            }

            if (empty($arCity) ) {
                $newCityFields = [
                    'ACTIVE' => 'N',
                    'IBLOCK_ID' => CPlace::$iBlockId,
                    'NAME' => $cityName,
                    'CODE' => CStringHelper::translit($cityName)
                ];
                $newCityFields['ID'] = CPlace::getInstance()->addSection($newCityFields);
                $placesCities[] = $arCity = $newCityFields;
            }

            Logger::dump('CITY: ' . $arCity['NAME'], false);

            if ($handle = fopen($file, 'r')) {
                $row = 0;
                while ($data = fgetcsv($handle, 1000, ';')) {

                    if ($row == 0) {
                        $row++;
                        continue; // Первая строка - названия полей
                    }
                    $placeName = $data[1];
                    $placeAddress = $data[2];
                    $placePhone = $data[3];

                    $placeID = CPlace::getInstance()->addElement([
                        'IBLOCK_ID' => CPlace::$iBlockId,
                        'IBLOCK_SECTION_ID' => $arCity['ID'] ? $arCity['ID'] : false,
                        'CODE' => strtolower(CStringHelper::translit($placeName) . '_' . CStringHelper::translit($placeAddress)),
                        'ACTIVE' => 'N',
                        'NAME' => $placeName,
                        'PROPERTY_VALUES' => [
                            'PLACE_WITHOUT_ONLINE' => 74,
                            'PLACE_ADRESS' => $placeAddress,
                            'PLACE_ADMIN_PHONES' => $placePhone,
                            'PLACE_COMPANY_ADDRESS' => CStringHelper::toWin($placeAddress),
                        ]
                    ]);
                    Logger::dump([
                        $placeID, $placeName, $placeAddress, $placePhone
                    ], false);
                    $row++;
                }
                fclose($handle);
            }
            unset($arCity);
        }
    }
}

$parser = new ZoonParser($_SERVER['DOCUMENT_ROOT'] . '/test/Places.html'); // https://zoon.ru/
Logger::print($parser->parsePlacesByPages($_REQUEST['cityN'], $_REQUEST['pageN']));
//Logger::print($parser->parsePages());

//$parser->parseZoon($_REQUEST['cityN']);
//$parser->insertIntoDB($_SERVER['DOCUMENT_ROOT'] . '/local/parser/ZOON/');
echo 'Время выполнения: '.round(microtime(true) - $start, 4).' сек.';