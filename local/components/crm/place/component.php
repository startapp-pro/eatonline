<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var CBitrixComponent $this
 * @var array $arParams
 * @var array $arResult
 * @var string $componentPath
 * @var string $componentName
 * @var string $componentTemplate
 * @global CDatabase $DB
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

if(!CModule::IncludeModule("iblock")) {
    $this->abortResultCache();
    return;
}

$dishes = CDishes::getInstance();
$arResult['NOTICE'] = [];

// Если пришли обновления для продукта
if (!empty($arParams['itemID'])) {

    if($arParams['active']!=NULL) {
        $el = new CIBlockElement;
        $el->Update($arParams['itemID'], Array('ACTIVE'=>$arParams['active']));
    } else {

        // рейтинг не может быть ниже 0 или выше 100
        $rating = $arParams['rating'];
        $rating = $rating < 0 ? 0 : $rating;
        $rating = $rating < 100 ? $rating : 100;

        // Обновление элемента инфоблока
        $arFields = [
            'IBLOCK_ID'         => $dishes::$iBlockId,
            'IBLOCK_SECTION_ID' => (int)$arParams['dishCategory'],
            'ACTIVE'            => 'Y',
            'NAME'              => $arParams['name'],
            'MODIFIED_BY'       => $USER->GetID(),
            'PROPERTY_VALUES'   => [
                //'OLD_PRICE'         => $arParams['ChangeDishOldPrice'],
                'DISH_PLACE'        => CUserHelper::getInstance()->getUserPlaceID(),
                'DISH_BY_UNITS'     => $arParams['measure'], // Вес у других единицах
                'DISH_RATING'       => $rating,  // Рейтинг блюда
                //'DISH_BY_WEIGHT'    => $arParams['measure'], // На развес
                //'DISH_DET_WEIGHT'    => $arParams['measure'],// Расшифровка веса
            ],
            'DETAIL_PICTURE'    => CFile::MakeFileArray($arParams['TEST_NAME_INPUT2']),
            'DETAIL_TEXT'       => $arParams['description'],
            'PREVIEW_PICTURE'   => CFile::MakeFileArray($arParams['TEST_NAME_INPUT2']),
        ];

        $dishes->updateElement($arParams['itemID'], $arFields);

        // Обновление товара
        $arFieldsProduct = [
            'ID' => $arParams['itemID'],
            'WEIGHT' => (int)$arParams['weight'],
            'MEASURE' => $arParams['measure'],
            'AVAILABLE' => 'Y'
        ];
        Bitrix\Catalog\Model\Product::update($arParams['itemID'], $arFieldsProduct);

        // Обновление цены
        $ppID = false;
        $allProductPrices = \Bitrix\Catalog\PriceTable::getList([
            'select' => ['*'],
            'filter' => [
                '=PRODUCT_ID' => $arParams['itemID'],
            ]
        ])->fetch();

        $ppID = $allProductPrices['ID'];

        $arFieldsPrice =[
            'CURRENCY'  => 'RUB',
            'PRICE'     => $arParams['price'],
        ];

        if ($ppID) {
            Bitrix\Catalog\Model\Price::update($ppID, $arFieldsPrice);
        } else {
            Bitrix\Catalog\Model\Price::add($arFieldsPrice);
        }

        $arResult['NOTICE']['TEXT'] = 'Блюдо обновлено';
        $arResult['NOTICE']['COLOR'] = 'green';
    }
}

// Если пришло новое блюдо
if ($arParams['action'] == 'add') {

    // рейтинг не может быть ниже 0 или выше 100
    $rating = $arParams['rating'];
    $rating = $rating < 0 ? 0 : $rating;
    $rating = $rating < 100 ? $rating : 100;

    $arProps = [
        'DISH_PLACE'         => CUserHelper::getInstance()->getUserPlaceID(),
        'DISH_BY_UNITS'      => $arParams['measure'], // Вес у других единицах
        'DISH_RATING'        => $rating,  // Рейтинг блюда
        //'DISH_BY_WEIGHT'    => $arParams['measure'], // На развес
        //'DISH_DET_WEIGHT'    => $arParams['measure'],// Расшифровка веса
        //'BASIS'             => $propertyBasis,
        //'ADDONS'            => $propertyAddons,
        //'OLD_PRICE'         => $arParams['AddNewDishOldPrice']
    ];

    $arFields = array(
        'ACTIVE'            => 'Y',
        'NAME'              => $arParams['name'],
        'CODE'              => Cutil::translit($arParams['name'], 'ru', ['replace_space' => '-', 'replace_other' => '-']),
        'IBLOCK_ID'         => $dishes::$iBlockId,
        'DETAIL_TEXT'       => $arParams['description'],
        'IBLOCK_SECTION_ID' => (int)$arParams['category'],
        'MODIFIED_BY'       => (int)$USER->GetID(),
        'DETAIL_PICTURE'    => CFile::MakeFileArray($arParams['DISH_PICTURE']),
        'PROPERTY_VALUES'   => $arProps,
    );

    if ($itemID = $dishes->addElement($arFields)) {
        $arFieldsProduct = [
            'ID' => $itemID,
            'WEIGHT' => (int)$arParams['weight'],
            'MEASURE' => $arParams['measure'],
            'AVAILABLE' => 'Y'
        ];
        if (Bitrix\Catalog\Model\Product::add($arFieldsProduct)) {
            $arFieldsPrice = [
                'PRODUCT_ID' => $itemID,
                'CATALOG_GROUP_ID' => 1,
                'PRICE' => (double)$arParams['price'],
                'CURRENCY' => 'RUB'
            ];
            Bitrix\Catalog\Model\Price::add($arFieldsPrice);
            $arResult['NOTICE']['TEXT'] = 'Блюдо добавлено!';
            $arResult['NOTICE']['COLOR'] = 'green';
        } else {
            $arResult['NOTICE']['TEXT'] = 'Блюдо добавлено, произошла ошибка добавления параметров каталога';
            $arResult['NOTICE']['COLOR'] = 'red';
        }
    } else {
        $arResult['NOTICE']['TEXT'] = $dishes->IBlockElementGateway->LAST_ERROR;
        $arResult['NOTICE']['COLOR'] = 'red';
    }
}

// Если пришел запрос на удаление блюда
if ($arParams['deleteProduct'] == 'Y' && $arParams['itemID']) {
    $dishes->deleteElement($arParams['itemID']);
    $arResult['NOTICE']['TEXT'] = 'Блюдо удалено';
    $arResult['NOTICE']['COLOR'] = 'green';
}

// Если пришшла новая кухня (раздел в ИБ Блюда)
if (!empty($arParams['NEW_CAT_NAME'])) {

    $arFields = array(
        'IBLOCK_ID' => $dishes->getIBlockID(),
        'IBLOCK_SECTION_ID' => $dishes->cuisineSection['ID'],
        'ACTIVE' => 'Y',
        'NAME' => $arParams['NEW_CAT_NAME'],
        'CODE' => Cutil::translit($arParams['NEW_CAT_NAME'], "ru", array("replace_space" => "-", "replace_other" => "-")),
        'SORT' => $arParams['SORT'],
    );

    if ($dishes->addSection($arFields)) {
        $arResult['NOTICE']['TEXT'] = 'Категория добавлена';
        $arResult['NOTICE']['COLOR'] = 'green';
    } else {
        $arResult['NOTICE']['TEXT'] = 'Ошибка добавления категории';
        $arResult['NOTICE']['COLOR'] = 'red';
    }
}

// Если пришшло обновление раздела
if (!empty($arParams['UPD_CAT_NAME'])) {

    $sectionID = $arParams['UPD_CAT_NAME'];

    $arFields = array(
        'ACTIVE' => 'Y',
        'IBLOCK_SECTION_ID' => $dishes->cuisineSection['ID'],
        'NAME' => $arParams['UPD_CAT_NAME'],
        'SORT' => $arParams['SORT'],
    );

    if ($dishes->updateSection($sectionID, $arFields)) {
        $arResult['NOTICE']['TEXT'] = 'Категория обновлена';
        $arResult['NOTICE']['COLOR'] = 'green';
    } else {
        $arResult['NOTICE']['TEXT'] = 'Ошибка обновления категории';
        $arResult['NOTICE']['COLOR'] = 'red';
    }
}

// Если пришел запрос на удаление категории
if ($arParams['section'] && $arParams['deleteSection'] == 'Y') {
    $dishes->deleteSection($arParams['section']);
    $arResult['NOTICE']['TEXT'] = 'Категория удалена';
    $arResult['NOTICE']['COLOR'] = 'green';
}

$placeID = $arParams['PLACE'];

$arResult['PLACE'] = CPlace::getInstance()->getPlaceByID($placeID);
$arResult['DISHES'] = $dishes->getDishesForPlaceBySections($placeID);
// @todo разобраться с двойной выборкой категорий!
$arResult['CATEGORIES'] = $arResult['DISHES'] ? $dishes->getCategories(array_keys($arResult['DISHES'])) : [];
$arResult['ALL_CATEGORIES'] = $dishes->getSections([], ['ID', 'NAME', 'CODE', 'UF_HTML_ICON']);
$arResult['MEASURE_TYPES'] = CDishes::getMeasureTypes();
if ($arResult['PLACE']['PROPERTIES']['PLACE_WORK_TIME']['VALUE']) {
    foreach ($arResult['PLACE']['PROPERTIES']['PLACE_WORK_TIME']['PROPERTY_VALUE_ID'] as $key => $propValue) {
        $arResult['PLACE']['WEEKLY_SCHEDULE'][$key]['VALUE'] = $arResult['PLACE']['PROPERTIES']['PLACE_WORK_TIME']['VALUE'][$key];
        $arResult['PLACE']['WEEKLY_SCHEDULE'][$key]['DESCRIPTION'] = $arResult['PLACE']['PROPERTIES']['PLACE_WORK_TIME']['DESCRIPTION'][$key];
    }
} else {
    $arResult['PLACE']['WEEKLY_SCHEDULE'] = CDateTimeHelper::getDefaultWeekArray();
}

// Если выбран раздел
if (!empty($arParams['section'])) {

    $arResult['SECTION'] = CPlace::getInstance()->getSectionByID((int)$arParams['section']);

    $arResult['SECTION_ACTIVE_DISHES'] = $dishes->getDishes([
        'ACTIVE' => 'Y',
        'ACTIVE_DATE' => 'Y',
        'SECTION_ID' => $arParams['section'],
        'PROPERTY_DISH_PLACE' => $placeID
    ]);
}

$arResult['DISHES_NON_ACTIVE'] = $dishes->getDishes([
    'ACTIVE' => 'N',
    'ACTIVE_DATE' => 'N',
    'PROPERTY_DISH_PLACE' => $placeID
]);

// Подготовка данных
//$arResult['TYPES_OF_DISHES'] = $restaurant->getDishTypes();
//$arResult['CUISINES'] = $dishes->getCuisines();
//$arResult['WEEKLY_SHEDULE'] = $restaurant::getWeeklySchedulePlaceholder();

$this->IncludeComponentTemplate();