<?php

use Bitrix\Iblock\SectionTable;
use Bitrix\Main\Application;

use Bitrix\Iblock\ElementTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;

class CCity
{
    /**
     * @var self
     */
    protected static $instance = null;

    private $currentCity;
    private $defaultCityCode = 'anapa';
    private $cityList = [];

    public function __construct()
    {
        $this->init();
    }

    public function init()
    {
        $this->currentCity = $this->_getCityFromSession();
        $cityCodeFromURL = $this->_getCityCodeFromURL();

        // Если есть сохраненный город, и город в субдомене отличается от сохраненного - сохраняем новый
        if ($this->currentCity) {
            if ($cityCodeFromURL && $cityCodeFromURL !== $this->getCurrentCityCode()) {

                if ($city = $this->searchCity($cityCodeFromURL)) { // Проверяем, есть ли город в БД
                    $this->setCurrentCity($cityCodeFromURL);
                } else { // Если нет - сохраняем дефолтный и редиректим с неправильного субоддомена
                    $city = self::getCityList($this->defaultCityCode);
                    if ($city['ID']) $this->_saveCity($city['ID'], $city['CODE'], $city['NAME']);
                    CEnvironment::redirect301();
                }
            }
        } else { // Если город не установлен
            if ($cityCodeFromURL) { // Проверяем, есть ли в субдомене
                $this->setCurrentCity($cityCodeFromURL);
            } elseif ($cityNameByIP = CStringHelper::toWin($this->_getCityNameByIP())) { // Если получается определить город по IP

                if ($city = $this->searchCity($cityNameByIP)) {
                    $this->_saveCity($city['ID'], $city['CODE'], $city['NAME']);
                }
            }
            // Если ничего не помогло, сохраняем дефолтный в $this->defaultCityCode
            if (!$this->currentCity) {
                $city = self::getCityList($this->defaultCityCode);
                if ($city['ID']) $this->_saveCity($city['ID'], $city['CODE'], $city['NAME']);
            }
        }
    }

    /**
     * Ищет город по параметру (Имя/код/ID)
     * @param $parameter
     * @return false|mixed
     */
    public function searchCity($parameter)
    {
        // На случай, если метод вызывается повторно, чтобы не делать выборку повторно
        if (!$this->cityList) {
            $this->cityList = self::getCityList();
        }

        foreach ($this->cityList as $city) { // Ищем среди существующих городов по названию
            if (strtolower($parameter) == strtolower($city['NAME']) || strtolower($parameter) == strtolower($city['CODE']) || $parameter == $city['ID'] ) {
                return $city;
            }
        }
        return false;
    }

    private static $ignoreCityWords = [
        'г.',
        'с.',
        'город',
        'село',
        'поселок',
        'посёлок',
        'поселение',
        'пгт',
    ];

    /**
     * Ищет город в базе
     * @param $cityName
     * @return array|false|null
     */
    public function searchNameDB($cityName)
    {
        $cityName = strtolower($cityName);
        // Вычёркиваем игнорируемые слова из навзвания
        foreach (self::$ignoreCityWords as $cityWord) {
            $cityName = str_replace($cityWord, '', $cityName);
        }
        // Если после обработок название есть - открываем файл и ищем
        if ($cityName) {
            try {
                $handle = fopen($_SERVER['DOCUMENT_ROOT'] . '/local/parser/cities.csv', 'r');
                while ($nameRow = fgetcsv($handle, 1000, ';')) { // Проверять разделитель
                    if (strpos(strtolower($nameRow[0]), $cityName) !== false) { // @todo подумать над preg_match("/\b$cityName\b/", strtolower($nameRow[0]))
                        fclose($handle);
                        return $nameRow[0];
                    }
                }
                fclose($handle);
            } catch (Exception $e) {
                Logger::log($e->getMessage());
            }
        }
        return false;
    }

    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Создаёт город (раздел в ИБ заведений)
     * @param $cityName
     * @return array
     */
    public static function add($cityName)
    {
        $newCityFields = [
            'ACTIVE' => 'Y',
            'IBLOCK_ID' => CPlace::$iBlockId,
            'NAME' => ucfirst(strtolower($cityName)),
            'CODE' => CStringHelper::translit(strtolower($cityName))
        ];
        $newCityFields['ID'] = CPlace::getInstance()->addSection($newCityFields);
        return $newCityFields;
    }

    public function getCurrentCity()
    {
        return $this->currentCity;
    }

    public function getCurrentCityID()
    {
        return self::getCurrentCity()['ID'];
    }

    public function getCurrentCityCode()
    {
        return self::getCurrentCity()['CODE'];
    }

    public function getCurrentCityName()
    {
        return self::getCurrentCity()['NAME'];
    }

    public function getCityByID($cityID)
    {
        $arResult = [];
        $arFilter = [
            'IBLOCK_ID' => CPlace::$iBlockId,
            'ID' => $cityID
        ];

        $rs = CIBlockSection::GetList(
            ['SECTION' => 'ASC'],
            $arFilter,
            false,
            ['ID', 'CODE', 'NAME'],
            false
        );

        if ($res = $rs->GetNext()) {
            $arResult = $res;
        }
        return $arResult;
    }

    private function _getCityCodeFromURL()
    {
        $cityCode = '';
        $domains = explode('.', $_SERVER['SERVER_NAME']);
        if (count($domains) > 2) {
            $cityCode = $domains[0];
            self::setCurrentCity($cityCode);
        }
        return $cityCode;
    }

    public function setCurrentCity($cityCode, $districtFlag = false)
    {
        $city = $this->getCityList($cityCode);
        if ($city['ID']) $this->_saveCity($city['ID'], $city['CODE'], $city['NAME'], $districtFlag);
        return !empty($this->getCurrentCityID());
    }

    public function getCityList($cityCode = NULL)
    {
        $arResult = [];
        $arFilter = [
            'IBLOCK_ID' => CPlace::$iBlockId,
            'ACTIVE' => 'Y'
        ];

        if ($cityCode) $arFilter['CODE'] = $cityCode;

        $rs = CIBlockSection::GetList(
            ['SECTION' => 'ASC'],
            $arFilter,
            false,
            ['ID', 'CODE', 'NAME', 'UF_CITY_COORDINATES'],
            false
        );

        while ($res = $rs->GetNext()) {

            if ($cityCode) {
                $arResult = $res;
            } else {
                $arResult[] = $res;
            }
        }
        return $arResult;
    }

    /**
     * Получает все города
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getAllCities()
    {
        $arResult = [];
        $arItems = SectionTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'IBLOCK_SECTION_ID'],
            'filter' => ['IBLOCK_ID' => CPlace::$iBlockId]
        ])->fetchAll();

        foreach ($arItems as $arItem) {
            $arResult[] = $arItem;
        }

        return $arResult;
    }

    private function _saveCity($cityID, $cityCode, $cityName, $districtFlag = false)
    {
        $this->currentCity['ID'] = $cityID;
        $this->currentCity['CODE'] = $cityCode;
        $this->currentCity['NAME'] = $cityName;
        empty($districtFlag) ?: $this->currentCity['DISTRICT'] = $districtFlag;

        $session = Application::getInstance()->getSession();
        $session->set('CITY', $this->currentCity);
    }

    private function _getCityFromSession()
    {
        $session = Application::getInstance()->getSession();
        return $session->get('CITY');
    }

    /**
     * Получает название города через ip-api.com
     * @return mixed
     */
    private function _getCityNameByIP()
    {
        $clientIP = $_SERVER['HTTP_X_FORWARDED_FOR'] ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];
        $ch = curl_init('http://ip-api.com/json/' . $clientIP . '?lang=ru');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        $res = curl_exec($ch);
        curl_close($ch);

        $res = json_decode($res, true);
        return $res['city'];
    }
}