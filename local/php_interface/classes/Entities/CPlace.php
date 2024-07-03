<?php


use Bitrix\Iblock\ElementTable;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;

class CPlace extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var self
     */
    public static $iBlockId = 5;

    /**
     * @return self
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * @param int $placeID
     * @return array
     */
    public function getPlaceByID(int $placeID)
    {
        $arResult = [];
        $dbResult = $this->getElementByID($placeID);

        if ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult = $arFields;
            $arResult['PROPERTIES'] = $arProps;
        }

        return $arResult;
    }

    public function getPlaceByCode($placeCode)
    {
        return ElementTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'IBLOCK_SECTION_ID'],
            'filter' => ['IBLOCK_ID' => self::$iBlockId, 'CODE' =>$placeCode]
        ])->fetchAll()[0];
    }

    public function getPlaces($arFilter = [], $by = '')
    {
        $arResult = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;

        $dbResult = $this->getList(['SORT' => 'ASC'], $arFilter);

        while($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            // Если указано поле для сортировки
            if ($by) {
                $arResult[$arFields[$by]][$arFields['ID']] = $arFields;
                $arResult[$arFields[$by]][$arFields['ID']]['PROPERTIES'] = $arProps;
            } else {
                $arResult[$arFields['ID']] = $arFields;
                $arResult[$arFields['ID']]['PROPERTIES'] = $arProps;
            }
        }

        return $arResult;
    }

    /**
     * Возвращает кухни
     * @return mixed
     */
    public function getPlaceTypes()
    {
        $arResult = [];
        $dbItems = CIBlockPropertyEnum::GetList([],[
            'IBLOCK_ID' => self::$iBlockId,
            'CODE' => 'PLACE_TYPE'
        ]);
        while ($arItem = $dbItems->Fetch()){
            $arResult[] = $arItem;
        }
        return $arResult;
    }

    /**
     * Облегченный метод для работы в парсере
     * @return array
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getAllPlaces()
    {
        $arResult = [];
        $arItems = ElementTable::getList([
            'select' => ['ID', 'CODE', 'NAME', 'IBLOCK_SECTION_ID'],
            'filter' => ['IBLOCK_ID' => self::$iBlockId]
        ])->fetchAll();

        foreach ($arItems as $arItem) {
            $arResult[$arItem['IBLOCK_SECTION_ID']][$arItem['ID']] = $arItem;
        }

        return $arResult;
    }

    /**
     * Получает координаты заведений
     * @todo дергает у всех заведений, надо бы оптимизировать
     * @return array
     */
    public function getPlacesCoordinates()
    {
        $arCities = [];
        $dbCities = CIBlockSection::GetList([], ['IBLOCK_ID' => self::$iBlockId], false, ['UF_CITY_COORDINATES']);

        while ($arSection = $dbCities->Fetch()) {
            $arCities[$arSection['ID']]['NAME'] = $arSection['NAME'];
            $mapCoordinates = explode(',', $arSection['UF_CITY_COORDINATES']);
            if (count($mapCoordinates) == 3) {
                $arCities[$arSection['ID']]['LAT'] = $mapCoordinates[0];
                $arCities[$arSection['ID']]['LON'] = $mapCoordinates[1];
                $arCities[$arSection['ID']]['ZOOM'] = $mapCoordinates[2];
            }
        }
        return $arCities;
    }

    public static function getResponsibleUsers($usersID)
    {
        $arSpecUser = [];

        $dbUser = \Bitrix\Main\UserTable::getList([
            'select' => [
                '*',
                'UF*',
            ],
            'filter' => [
                'ID' => $usersID,
                'ACTIVE' => 'Y'
            ]
        ]);

        while ($arUser = $dbUser->fetch()){
            $arSpecUser[] = $arUser;
        }

        return $arSpecUser;
    }

    /**
     * Возвращает минимальное время доставки, либо среднее - если в свойстве указан диапозон
     * @param $deliveryTime
     * @return int
     */
    public static function getDeliveryTimeAverage($deliveryTime)
    {
        preg_match('/.*?(\d{1,3}).*?(\d{1,3}).*?/i', $deliveryTime, $matches);
        if ($matches[2]) {
            return intval(($matches[1] + $matches[2]) / 2);
        }
        return intval($matches[1]);
    }

    public function addPlaceAdmin($placeID, $userID)
    {
        $this->updateElementProperties($placeID, ['PLACE_ADMINS' => $userID]);
    }

    /**
     * Получает список заведений, админом которых явзяется пользователь
     * @param null $userID
     * @return array
     */
    public function getUserPlacesID($userID = NULL)
    {
        global $USER;
        $arResult = [];

        $arFilter = [
            'IBLOCK_ID' => self::$iBlockId,
            'PROPERTY_PLACE_ADMINS' => $userID == NULL ? $USER->GetID() : $userID
        ];

        $dbResult = $this->IBlockElementGateway::GetList(['SORT'=>'ASC'], $arFilter, false, false, ['ID', 'NAME', 'PROPERTY_PLACE_ADMINS']);
        while($place = $dbResult->GetNext()) {
            $arResult[] = $place['ID'];
        }
        return $arResult;
    }

    /**
     * Возвращает первое заведение текущего пользователя
     * @deprecated
     * @param int $userID
     * @return mixed
     */
    public function getUserPlaceID()
    {
        global $USER;
        return self::getInstance()->getUserPlacesID($USER->GetID())[0];
    }

    /**
     * Получает список админов заведения
     * @param $placeID
     * @return array
     */
    public function getPlaceAdmins($placeID)
    {
        $arResult = [];

        $arFilter = [
            'IBLOCK_ID' => self::$iBlockId,
            'ID' => $placeID
        ];

        $dbResult = $this->IBlockElementGateway::GetList(['SORT' => 'ASC'], $arFilter, false, false, ['ID', 'NAME', 'PROPERTY_PLACE_ADMINS']);
        while ($place = $dbResult->GetNext()) {
            $arResult[] = $place['PROPERTY_PLACE_ADMINS_VALUE'];
        }
        return $arResult;
    }

    public function savePlaceTelegramChatID($placeID, $chatID)
    {
        $this->updateElementProperties($placeID, ['PLACE_TELEGRAM' => $chatID]);
    }
}