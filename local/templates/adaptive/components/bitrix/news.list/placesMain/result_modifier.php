<?
/**
 * @var $APPLICATION
 * @var $arResult
 */
$arOpenPlaces = [];
$arClosedPlaces = [];

$arReviews = CReviews::getInstance()->getReviews();

//$arDishes = CDishes::getInstance()->getDishes();

// Если пришел тип блюда
if ($_REQUEST['dishType']) {
    $arFilter['dishType'] = $_REQUEST['dishType'];
    $APPLICATION->AddChainItem('Блюда', '/'. $arFilter['dishType']);

    $section = CIBlockSection::GetList(
        [],
        ['IBLOCK_ID' => CDishes::$iBlockId, 'CODE' => $arFilter['dishType']],
        false,
        ['ID', 'CODE']
    )->Fetch();

    $ipropValues = new \Bitrix\Iblock\InheritedProperty\SectionValues(CEnvironment::getParam('dishesIBlockID'), $section['ID']);
    $IPROPERTY  = $ipropValues->getValues();

    $title = CSEO::checkTitleForCurrentLink();
    $title ??= $IPROPERTY['SECTION_META_TITLE'];

    $description = CSEO::checkDescriptionForCurrentLink();
    $description ??= $IPROPERTY['SECTION_META_DESCRIPTION'];

    if ($title) {
        $APPLICATION->SetPageProperty("title", $title);
        $APPLICATION->SetTitle($title);
    }
    if ($description) {
        $APPLICATION->SetPageProperty("description", $description);
    }

    if ($IPROPERTY['SECTION_META_KEYWORDS']) {
        $APPLICATION->SetPageProperty("keywords", $IPROPERTY['SECTION_META_KEYWORDS']);
    }
}

$i = 0;
$placesWithoutDishes = [];
foreach ($arResult['ITEMS'] as $item) {

    if (array_key_exists($item['ID'], $arReviews)) {

        foreach ($arReviews[$item['ID']] as $review) {
            $placeEvals[] = intval($review['PROPERTIES']['REVIEW_RATE']['VALUE']);
        }

        $item['REVIEW'] = $arReviews[$item['ID']][0];
        $item['REVIEWS_COUNT'] = count($arReviews[$item['ID']]);
        $item['RATING'] = number_format(array_sum($placeEvals)/count($placeEvals), 1, '.', ',');
        $item['MAX_RATING'] = max($placeEvals);
    }

    $item['DISHES'] = false;

    if ($arFilter) {
        $item['DISHES'] = CDishes::getInstance()->getRandomDishesForRestaurant($item['ID'], 10, $arFilter['dishType']);
        if (empty($item['DISHES'])) {
            unset($arResult['ITEMS'][$i]);
            continue;
        }
    } else {
        $item['DISHES'] = CDishes::getInstance()->getRandomDishesForRestaurant($item['ID'], 10);
    }

    $placeSoon = $item['PROPERTIES']['PLACE_COMINGSOON']['VALUE'];
    $placeWithoutOnline = $item['PROPERTIES']['PLACE_WITHOUT_ONLINE']['VALUE'];
    $placeClosed = CPlaceHelper::isPlaceClosed($item['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'], $item['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'], $item['PROPERTIES']['PLACE_WORK_TIME']['VALUE']);
    $placeOutput = false;

    if ($item['PROPERTIES']['PLACE_OUTPUTS']['VALUE']) {
        $placeOutput = checkOutputDays($item['PROPERTIES']['PLACE_OUTPUTS']['VALUE']);
    }

    $placeHaveNotDishes = empty($item['DISHES']);

    if ($placeHaveNotDishes) {
        $placesWithoutDishes[] = $item;
    } else {
        if ($placeSoon || $placeClosed || $placeOutput || $placeWithoutOnline) {
            $arClosedPlaces[] = $item;
        } else {
            $arOpenPlaces[] = $item;
        }
    }
    $i++;
}

$arResult['ITEMS'] = array_merge($arOpenPlaces, $arClosedPlaces, $placesWithoutDishes);

// Вывод баннера (пока только на десктопе)
if (CEnvironment::isDesktop()) {
    $arResult['BANNER'] = CBanner::getInstance()->getRandomBannerForCity(CCity::getInstance()->getCurrentCityID());
}

$categories = [];

$entity = \Bitrix\Iblock\Model\Section::compileEntityByIblock(CDishes::$iBlockId);

$dbCategories = $entity::getList([
    'select' => ['ID', 'NAME', 'CODE', 'UF_HTML_ICON'],
    'filter' => ['IBLOCK_ID' => CDishes::$iBlockId]
]);

while ($arItem = $dbCategories->fetch()) {
    $categories[$arItem['ID']] = $arItem;
}

$arResult['CATEGORIES'] = $categories;

$tmp = CCuisines::getInstance()->getCuisines();
if (!empty($tmp)) 
    foreach ($tmp as $cat) {
        $arResult['COUCINES'][$cat['ID']] = $cat;
    }


$arResult['CITIES'] = citiesInfo();