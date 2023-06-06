<?php


class CDishes extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var int
     */
    public static $iBlockId;

    /**
     * @return self
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
            self::$iBlockId = CEnvironment::getParam('dishesIBlockID');
        }

        return self::$instance;
    }

    /**
     * Возвращает блюда, сортирует по заведениям.
     * Если указан $restaurantID - выбирает только для него
     * @param $restaurantID
     * @return array
     */
    public function getDishes($restaurantID = NULL)
    {
        $result = [];
        $arSelect = Array('ID', 'IBLOCK_ID', 'NAME', 'DATE_ACTIVE_FROM', 'TIMESTAMP_X', 'DETAIL_PICTURE', 'PREVIEW_TEXT', 'PROPERTY_*');

        $arFilter['IBLOCK_ID'] = self::$iBlockId;
        if (!empty($restaurantID)) $arFilter['PROPERTY_DISH_PLACE'] = $restaurantID;

        $dbResult = $this->IBlockElementGateway->GetList(Array(), $arFilter, false, false, $arSelect);

        while ($res = $dbResult->GetNextElement()) {

            $arDish = $res->GetFields();
            $arDish['PROPERTIES'] = $res->GetProperties();

            $restaurantID = $arDish['PROPERTIES']['DISH_PLACE']['VALUE'];

            $result[$restaurantID][] = $arDish;
        }
        return $result;
    }

    /**
     * Выбирает рандомные блюда для заведения. С параметром $dishTypeCode - дополнительно фильтрует тип блюда
     * @param $restaurantID
     * @param $dishTypeCode
     * @param $count
     * @return array
     */
    public function getRandomDishesForRestaurant($restaurantID, $count, $dishTypeCode = NULL)
    {
        $dishesList = [];

        $arFilter =
            [
                'IBLOCK_ID' => CEnvironment::getParam('dishesIBlockID'),
                'PROPERTY_DISH_PLACE' => $restaurantID,
                'ACTIVE' => 'Y'
            ];

        $nTopCount = false;
        if (!empty($dishTypeCode)) $arFilter['SECTION_CODE'] = $dishTypeCode;
        if (!empty($count)) $nTopCount = ['nTopCount' => $count];

        $dbDishes = $this->getList(
            ['SORT' => 'RAND'],
            $arFilter,
            false,
            $nTopCount,
            ['ID', 'NAME', 'DETAIL_PICTURE', 'CATALOG_PRICE_1', 'CATALOG_GROUP_1', 'PROPERTY_DISH_DET_WEIGHT', 'PROPERTY_DISH_BY_UNITS']
        );

        while ($arDishes = $dbDishes->GetNext()) {
            $dishesList[] = $arDishes;
        }

        return $dishesList;
    }
}