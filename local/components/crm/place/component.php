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
if (!empty($arParams['product'])) {

    if($arParams['act']!=NULL){
        $el = new CIBlockElement;
        $el->Update($arParams['product'], Array('ACTIVE'=>$arParams['act']));
    } else {

        $propertyBasis = [];
        $propertyAddons = [];

        // Если при редактировании опции были убраны - удаляем. Иначе - записываем
        if ($arParams['deleteOptions'] == 0) {

            if (!empty($arParams['basisNames'] && is_array($arParams['basisNames']))) {
                foreach ($arParams['basisNames'] as $key => $basisName) {
                    $propertyBasis[$key]['DESCRIPTION'] = $basisName;
                }
            }

            if (!empty($arParams['basisPrices'] && is_array($arParams['basisPrices']))) {
                foreach ($arParams['basisPrices'] as $key => $basisPrice) {
                    $propertyBasis[$key]['VALUE'] = $basisPrice;
                }
            }

            if (!empty($arParams['addonsNames'] && is_array($arParams['addonsNames']))) {
                foreach ($arParams['addonsNames'] as $key => $basisName) {
                    $propertyAddons[$key]['DESCRIPTION'] = $basisName;
                }
            }

            if (!empty($arParams['addonsPrices'] && is_array($arParams['addonsPrices']))) {
                foreach ($arParams['addonsPrices'] as $key => $basisPrice) {
                    $propertyAddons[$key]['VALUE'] = $basisPrice;
                }
            }
        }
        if($arParams['pickupDish']) {
            $property_enums = CIBlockPropertyEnum::GetList(Array(), Array('IBLOCK_ID'=>CPlace::$iBlockId, "CODE"=>"DISCOUNT_PICKUP", "XML_ID"=>$arParams['pickupDish']));
            while($enum_fields = $property_enums->GetNext()){
                $discount = $enum_fields["ID"];
            }
        } else {
            $property_enums = CIBlockPropertyEnum::GetList(Array(), Array("IBLOCK_ID"=>CPlace::$iBlockId, "CODE"=>"DISCOUNT_PICKUP", "XML_ID"=>'N'));
            while($enum_fields = $property_enums->GetNext()){
                $discount = $enum_fields["ID"];
            }
        }

        $arProps = array(
            'BASIS'             => $propertyBasis,
            'ADDONS'            => $propertyAddons,
            'WEIGHT'            => $arParams['ChangeDishWeight'],
            'PRICE'             => $arParams['ChangeDishPrice'],
            'OLD_PRICE'         => $arParams['ChangeDishOldPrice'],
            'CONSISTANCE'       => str_replace('"', "'", $arParams['two']),
            'COMPANY'           => $arParams['restid'],
            'MEASURE'           => $arParams['ml'] ? CEnvironment::idProperty('M', "MEASURE") : CEnvironment::idProperty('G', "MEASURE"),
            'DISCOUNT_PICKUP'   => $discount
        );

        $arFields = array(
            'NAME'              => $arParams['name'],
            'MODIFIED_BY'       => $USER->GetID(),
            'IBLOCK_SECTION'    => $arParams['section'],
            'PROPERTY_VALUES'   => $arProps,
            "DETAIL_PICTURE"    => CFile::MakeFileArray($arParams['TEST_NAME_INPUT2']),
            "PREVIEW_PICTURE"   => CFile::MakeFileArray($arParams['TEST_NAME_INPUT2']),
        );

        // Если обновление выполнять только через update - у него обновятся все поля,
        // что в текущем контексте вызывает обнуление свойства "администратор ресторана"
        $dishes->updateElement($arParams['product'], $arFields);
        $dishes->updateElementProperties($arParams['product'], $arProps);

        $arResult['NOTICE']['TEXT'] = 'Блюдо обновлено';
        $arResult['NOTICE']['COLOR'] = 'green';
    }
}

// Если пришло новое блюдо
if ($arParams['action'] == 'add') {

    $arProps = array(
        //'BASIS'             => $propertyBasis,
        //'ADDONS'            => $propertyAddons,
        'WEIGHT'            => $arParams['AddNewDishWeight'],
        'PRICE'             => $arParams['AddNewDishPrice'],
        'OLD_PRICE'         => $arParams['AddNewDishOldPrice'],
        'CONSISTANCE'       => str_replace('"', "'", $arParams['two']),
        'COMPANY'           => $arParams['restid'],
        'COMPANY_USER'      => $USER->GetID(),
        'MEASURE'           => $arParams['ml'] ? CEnvironment::idProperty('M', "MEASURE") : CEnvironment::idProperty('G', "MEASURE")
    );

    $arFields = array(
        "ACTIVE"            => "Y",
        'NAME'              => $arParams['name'],
        "IBLOCK_ID"         => $dishes->getIBlockID(),
        "IBLOCK_SECTION_ID" => $arParams['section'],
        'MODIFIED_BY'       => $USER->GetID(),
        "DETAIL_PICTURE"    => CFile::MakeFileArray($arParams['TEST_NAME_INPUT']),
        "PREVIEW_PICTURE"   => CFile::MakeFileArray($arParams['TEST_NAME_INPUT']),
        'PROPERTY_VALUES'   => $arProps
    );

    if ($arResult['NEW_PRODUCT'] = $dishes->addElement($arFields)) {
        $arResult['NOTICE']['TEXT'] = 'Блюдо добавлено!';
        $arResult['NOTICE']['COLOR'] = 'green';
    } else {
        $arResult['NOTICE']['TEXT'] = 'Блюдо не добавлено!';
        $arResult['NOTICE']['COLOR'] = 'red';
    }
}

// Если пришел запрос на удаление блюда
if ($arParams['deleteProduct'] == 'Y') {
    $dishes->deleteElement($arParams['productId']);
    $arResult['NOTICE']['TEXT'] = 'Блюдо удалено';
    $arResult['NOTICE']['COLOR'] = 'red';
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
$arResult['DISHES'] = CDishes::getInstance()->getDishesForPlaceBySections($placeID);
$arResult['CATEGORIES'] = CDishes::getInstance()->getCategories(array_keys($arResult['DISHES']));

// Если выбран раздел

if (!empty($arParams['section'])) {

    $arResult['SECTION'] = CPlace::getInstance()->getSectionByID($arParams['section']);

    $arResult['DISHES'] = $dishes->getDishes([
        'ACTIVE' => 'Y',
        'ACTIVE_DATE' => 'Y',
        'SECTION_ID' => $arParams['section'],
        'PROPERTY_DISH_PLACE' => $placeID
    ]);
}

// Если запрошен стоп-лист
if (!empty($arParams['stop'])) {
    $arResult['DISHES_NON_ACTIVE'] = $dishes->getDishes([
        'ACTIVE' => 'N',
        'ACTIVE_DATE' => 'Y',
        'SECTION_ID' => $arParams['section'],
        'PROPERTY_DISH_PLACE' => $placeID
    ]);
}

// Подготовка данных
//$arResult['TYPES_OF_DISHES'] = $restaurant->getDishTypes();
//$arResult['CUISINES'] = $dishes->getCuisines();
//$arResult['WEEKLY_SHEDULE'] = $restaurant::getWeeklySchedulePlaceholder();

$this->IncludeComponentTemplate();