<?php

use Bitrix\Main\Application;

class CCity extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    private static $currentCity;
    // ¬ыбираемый город по умолчанию
    private static $defaultCityCode = 'anapa';

    public function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
            self::$iBlockId = CEnvironment::getParam('restaurantIBlockID');
        }

        return self::$instance;
    }

    public static function getCurrentCity()
    {
        if (!self::$currentCity) {

            global $APPLICATION;
            $session = Application::getInstance()->getSession();

            if ($cityID = $APPLICATION->get_cookie('CITY_CODE')) {
                $city = self::getCityList($cityID);
                self::saveCity($city['ID'], $city['CODE'], $city['NAME']);
            }

            if (!self::$currentCity) self::$currentCity = $session->get('CITY');

            // если город не установлен в cookie или сессии
            if (empty(self::$currentCity)) {
                self::setCurrentCity(self::$defaultCityCode);
            }
        }
        return self::$currentCity;
    }

    public static function setCurrentCity($cityCode = NULL)
    {
        if ($cityCode) {
            $city = self::getCityList($cityCode);
            if ($city['ID']) self::saveCity($city['ID'], $city['CODE'], $city['NAME']);
        } elseif ($cityNameByIP = self::getCityNameByIP()) {

            $cityList = self::getCityList();

            foreach ($cityList as $city) {
                if ($cityNameByIP == $city['NAME']) {
                    self::saveCity($city['ID'], $city['CODE'], $city['NAME']);
                }
            }
        }
        return !empty(self::getCurrentCityID());
    }

    public static function getCityList($cityCode = NULL)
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

    public static function getCurrentCityID()
    {
        return self::getCurrentCity()['ID'];
    }

    public static function getCurrentCityCode()
    {
        return self::getCurrentCity()['CODE'];
    }

    public static function getCurrentCityName()
    {
        return self::getCurrentCity()['NAME'];
    }

    /**
     * ѕолучает название города через ip-api.com
     * @return mixed
     */
    private static function getCityNameByIP()
    {
        $ch = curl_init('http://ip-api.com/json/' . $_SERVER['REMOTE_ADDR'] . '?lang=ru');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        $res = curl_exec($ch);
        curl_close($ch);

        $res = json_decode($res, true);
        print_r($res);
        return $res['city'];
    }

    public static function saveCity($cityID, $cityCode, $cityName)
    {
        self::$currentCity['ID'] = $cityID;
        self::$currentCity['CODE'] = $cityCode;
        self::$currentCity['NAME'] = $cityName;

        setcookie('CITY_CODE', $cityCode, strtotime('+30 days'));
        setcookie('CITY_NAME', $cityName, strtotime('+30 days'));

        $session = Application::getInstance()->getSession();
        $session->set('CITY', self::$currentCity);
    }
}