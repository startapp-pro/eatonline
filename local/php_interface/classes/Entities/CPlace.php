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

            // ≈сли указано поле дл€ сортировки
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
     * ¬озвращает кухни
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
     * ќблегченный метод дл€ работы в парсере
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
     * ѕолучает координаты заведений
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

    public static function getResponsibleUsers($placeID)
    {
        $arSpecUser = [];

        $dbUser = \Bitrix\Main\UserTable::getList([
            'select' => [
                '*',
                'UF*',
            ],
            'filter' => [
                'UF_PLACE' => $placeID,
                'ACTIVE' => 'Y'
            ]
        ]);

        while ($arUser = $dbUser->fetch()){
            $arSpecUser[] = $arUser;
        }

        return $arSpecUser;
    }

    /**
     * ¬озвращает минимальное врем€ доставки, либо среднее - если в свойстве указан диапозон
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
}