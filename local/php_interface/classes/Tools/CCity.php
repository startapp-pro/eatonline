<?php

use Bitrix\Main\Application;

class CCity
{
    /**
     * @var self
     */
    protected static $instance = null;

    private $currentCity;
    private $defaultCityCode = 'anapa';
    private $cityCodeFromURL;

    public function __construct()
    {
        $this->currentCity = $this->_getCityFromSession();
        $this->cityCodeFromURL = $this->_getCityCodeFromURL();

        if ($this->currentCity) { // Если есть сохраненный город

            if ($this->cityCodeFromURL) { // Проверяем, есть ли в субдомене

                if ($this->cityCodeFromURL !== $this->getCurrentCityCode()) { // Если город из субдомена не соответствует - сохраняем новый город из субдомена
                    $this->setCurrentCity($this->cityCodeFromURL);
                }
            }
        } else { // Если город не установлен
            if ($this->cityCodeFromURL) { // Проверяем, есть ли в субдомене
                $this->setCurrentCity($this->cityCodeFromURL);
            } elseif ($cityNameByIP = CStringHelper::convertToWin($this->_getCityNameByIP())) { // Если получается определить город по IP

                $cityList = self::getCityList();

                foreach ($cityList as $city) { // Ищем среди существующих городов по названию
                    if ($cityNameByIP == $city['NAME']) {
                        $this->_saveCity($city['ID'], $city['CODE'], $city['NAME']);
                    }
                }
            }
            // Если ничего не помогло, сохраняем дефолтный в $this->defaultCityCode
            if (!$this->getCurrentCity()) {
                $city = self::getCityList($this->defaultCityCode);
                if ($city['ID']) $this->_saveCity($city['ID'], $city['CODE'], $city['NAME']);
            }
        }
    }

    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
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
            'IBLOCK_ID' => CEnvironment::getParam('restaurantIBlockID')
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
        $ch = curl_init('http://ip-api.com/json/' . $_SERVER['REMOTE_ADDR'] . '?lang=ru');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        $res = curl_exec($ch);
        curl_close($ch);

        $res = json_decode($res, true);
        return $res['city'];
    }
}