<?php


use Bitrix\Catalog\ProductTable;
use Bitrix\Main\ArgumentException;

class CDishes extends CIBlockRepository
{
    /**
     * @var self
     */
    protected static $instance = null;

    /**
     * @var int
     */
    public static $iBlockId = 4;

    /**
     * Стандартный набор полей для выборки
     * @var int
     */
    public static $defaultArSelect = [
        'ID', 'IBLOCK_ID', 'NAME', 'DATE_ACTIVE_FROM', 'ACTIVE', 'TIMESTAMP_X', 'DETAIL_PICTURE', 'DETAIL_TEXT', 'IBLOCK_SECTION_ID', 'CATALOG_PRICE_1', 'PROPERTY_*'
    ];

    /**
     * Используемые обработки
     * @var array
     */
    public static $availableActions = array(
        'addElement',
        'updateElementProperties',
        'deleteElement',
        'addSection',
        'updateSection',
        'deleteSection',
    );

    /**
     * Соответствие единиц измерения в свойстве и в каталоге
     * @var int[]
     */
    public static $measures = [
        0 => 3,  // Граммы
        47 => 2, // Литры
        40 => 5  // Штуки
    ];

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
     * Получает категории блюд
     * @param false $IDs
     * @return mixed
     */
    public function getCategories($IDs = false)
    {
        $arFilter = [
            'IBLOCK_ID' => self::$iBlockId
        ];

        empty($IDs) ?: $arFilter['ID'] = $IDs;

        $dbResult = $this->getSectionsList(['SORT' => 'ASC'], $arFilter);
        $i = 0;
        while ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arResult[$arFields['ID']] = $arFields;
            $arResult[$arFields['ID']]['PROPERTIES'] = $arProps;

            $i++;
        }

        return $arResult;
    }

    public function getSections($arFilter = [], $arSelect = [])
    {
        $categories = [];
        $arFilter['IBLOCK_ID'] = CDishes::$iBlockId;
        $arSelect = $arSelect ? $arSelect : ['ID', 'NAME', 'CODE'];

        $entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock(CDishes::$iBlockId);

        $dbCategories = $entity::getList([
            'select' => $arSelect,
            'filter' => $arFilter
        ]);

        while ($arItem = $dbCategories->fetch()) {
            $categories[$arItem['ID']] = $arItem;
        }

        return $categories;
    }

    public function getDishesForPlaceBySections($placeID)
    {
        $result = [];

        $arFilter = [
            'IBLOCK_ID' => self::$iBlockId,
            'PROPERTY_DISH_PLACE' => $placeID,
            'ACTIVE' => 'Y'
        ];

        $dbResult = $this->IBlockElementGateway->GetList(Array(), $arFilter, false, false, self::$defaultArSelect);

        while ($res = $dbResult->GetNextElement()) {

            $arDish = $res->GetFields();
            $arDish['PROPERTIES'] = $res->GetProperties();

            // @todo если вдруг захочется перейти на выборку штатной единицы измерения
            // $arMeasure = ProductTable::getCurrentRatioWithMeasure($arDish['ID']);
            // $arDish['MEASURE'] = $arMeasure[$arDish['ID']]['MEASURE']['SYMBOL_RUS'];

            $result[$arDish['IBLOCK_SECTION_ID']][] = $arDish;
        }
        return $result;
    }



    /**
     * Возвращает блюда, сортирует по заведениям.
     * @return array
     */
    public function getAllDishesByPlaces()
    {
        $result = [];
        $arFilter['IBLOCK_ID'] = self::$iBlockId;

        $dbResult = $this->IBlockElementGateway->GetList(
            Array('SORT' => 'RAND'),
            $arFilter,
            false,
            false,
            ['ID', 'NAME', 'DETAIL_PICTURE', 'CATALOG_PRICE_1', 'CATALOG_GROUP_1', 'PROPERTY_DISH_DET_WEIGHT', 'PROPERTY_DISH_BY_UNITS']
        );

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

        $arOrder = [
            'PROPERTY_DISH_RATING' => 'DESC'
        ];

        $arFilter =
            [
                'IBLOCK_ID' => CEnvironment::getParam('dishesIBlockID'),
                'PROPERTY_DISH_PLACE' => $restaurantID,
                'INCLUDE_SUBSECTIONS' => 'Y',
                'ACTIVE' => 'Y'
            ];

        $nTopCount = false;
        if (!empty($dishTypeCode)) $arFilter['SECTION_CODE'] = $dishTypeCode;
        if (!empty($count)) $nTopCount = ['nTopCount' => $count];

        $dbDishes = $this->getList(
            $arOrder,
            $arFilter,
            false,
            $nTopCount,
            ['ID', 'NAME', 'DETAIL_PICTURE', 'CATALOG_PRICE_1', 'CATALOG_GROUP_1', 'PROPERTY_DISH_DET_WEIGHT', 'PROPERTY_DISH_BY_UNITS', 'PROPERTY_DISH_RATING']
        );

        while ($arDishes = $dbDishes->GetNext()) {
            $dishesList[] = $arDishes;
        }

        return $dishesList;
    }

    /**
     * Возвращает блюда по ID
     * @param $IDs int|array
     * @return array
     */
    public function getDishesByIDs($IDs)
    {
        $dishesList = [];

        $dbDishes = $this->getList(
            ['SORT' => 'ASC'],
            ['ID' => $IDs],
            false,
            false,
            self::$defaultArSelect
        );

        while ($res = $dbDishes->GetNextElement()) {
            $arFields = $res->GetFields();
            $dishesList[$arFields['ID']] = $arFields;
            $dishesList[$arFields['ID']]['PROPERTIES'] = $res->GetProperties();
        }

        return $dishesList;
    }

    public function getDishByID($ID)
    {
        $arDish = $this->getDishes(['ID' => $ID]);
        return array_shift($arDish);
    }

    /**
     * Получает блюда по фильтру
     * @param array $arFilter
     * @param bool $byID
     * @return array
     * @throws ArgumentException
     */
    public function getDishes($arFilter = [], $byID = false)
    {
        $result = [];

        $arFilter['IBLOCK_ID'] = self::$iBlockId;

        $dbResult = $this->IBlockElementGateway->GetList([], $arFilter, false, false, self::$defaultArSelect);

        $i = 0;
        while ($res = $dbResult->GetNextElement()) {

            $arFields = $res->GetFields();
            $arProps = $res->GetProperties();

            $arMeasure = ProductTable::getCurrentRatioWithMeasure($arFields['ID']);

            if ($byID) {
                $result[$arFields['ID']] = $arFields;
                $result[$arFields['ID']]['MEASURE_NAME'] = $arMeasure[$arFields['ID']]['MEASURE']['SYMBOL_RUS'];
                $result[$arFields['ID']]['PROPERTIES'] = $arProps;
            } else {
                $result[$i] = $arFields;
                $result[$i]['MEASURE_NAME'] = $arMeasure[$arFields['ID']]['MEASURE']['SYMBOL_RUS'];
                $result[$i]['PROPERTIES'] = $arProps;
            }

            $i++;
        }
        return $result;
    }

    public static function getMeasureTypes()
    {
        $measureTypes = [];
        $dbMeasure = CIBlockPropertyEnum::GetList(Array('DEF'=>'DESC', 'SORT'=>'ASC'), Array('IBLOCK_ID'=>self::$iBlockId, 'CODE'=>'DISH_BY_UNITS'));
        while ($measureType = $dbMeasure->Fetch()) {
            $measureTypes[] = $measureType;
        }
        return $measureTypes;
    }

    public function getDishesByRating($placeID, $count = false)
    {
        $dishes =[];

        $arOrder = [
            'PROPERTY_DISH_RATING' => 'DESC'
        ];

        $arFilter = [
            'PROPERTY_DISH_PLACE' => $placeID,
            'ACTIVE' => 'Y'
        ];

        $nTopCount = $count ? ['nTopCount' => $count] : false;

        $dbDishes = CDishes::getInstance()->getList(
            $arOrder,
            $arFilter,
            false,
            $nTopCount,
            ['*']
        );

        while ($arDish = $dbDishes->GetNextElement()) {
            $dish = $arDish->GetFields();
            $dish['PROPERTIES'] = $arDish->GetProperties();
            $dishes[] = $dish;
        }
        return $dishes;
    }

    /**
     * Изменяет рейтинг блюда $dish на величину $count
     * Положительное $count - увеличивает, отрицательное - уменьшает
     * @param $dish
     * @param $count
     */
    public function changeDishRating($dish, $count)
    {
        $currentRating = $dish['PROPERTIES']['DISH_RATING']['VALUE'] ? $dish['PROPERTIES']['DISH_RATING']['VALUE'] : $dish['PROPERTY_DISH_RATING_VALUE'];
        $this->updateElementProperties($dish['ID'], ['DISH_RATING' => $currentRating + $count]);
    }

    /**
     * Уменьшает рейтинг блюд на 1
     * @param $arDishes
     * @param int $count
     */
    public function reduceDishesRating($arDishes, $count = -1)
    {
        foreach ($arDishes as $arDish) {
            if ($arDish['PROPERTY_DISH_RATING_VALUE'] > 0 || $arDish['PROPERTIES']['DISH_RATING']['VALUE'] > 0) {
                $this->changeDishRating($arDish, $count);
            }
        }
    }

    /**
     * Увеличивает у блюд рейтинг
     * @param $arDishes
     * @param int $count
     */
    public function increaseDishesRating($arDishes, $count = 1)
    {
        foreach ($arDishes as $arDish) {
            if ($arDish['PROPERTY_DISH_RATING_VALUE'] < 100 || $arDish['PROPERTIES']['DISH_RATING']['VALUE'] < 100) {
                $this->changeDishRating($arDish, $count);
            }
        }
    }

    /**
     * Получает только активные блюда из раздела
     * @param $sectionID
     * @param bool $byID
     * @return array
     */
    public function getActiveDishesFromSection($sectionID, $byID = false)
    {
        return $this->getDishes(
            [
                'ACTIVE' => 'Y',
                'ACTIVE_DATE' => 'Y',
                'SECTION_ID' => $sectionID
            ],
            $byID
        );
    }
}