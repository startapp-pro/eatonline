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
}

$i = 0;
foreach ($arResult['ITEMS'] as $item) {

    if (in_array($item['ID'], $arReviews)) {
        $arResult['ITEMS'][$i]['reviews'] = $arReviews[$item['ID']];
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
    $placeClosed = !isPlaceOpened($item['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'], $item['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE']);
    $placeOutput = false;

    if ($item['PROPERTIES']['PLACE_OUTPUTS']['VALUE']) {
        $placeOutput = checkOutputDays($item['PROPERTIES']['PLACE_OUTPUTS']['VALUE']);
    }

    if ($placeSoon || $placeClosed || $placeOutput) {
        $arClosedPlaces[] = $item;
    } else {
        $arOpenPlaces[] = $item;
    }
    $i++;
}

$arResult['ITEMS'] = array_merge($arOpenPlaces, $arClosedPlaces);