<?
/**
 * @var $arResult
 */
$arOpenPlaces = [];
$arClosedPlaces = [];

$arReviews = CReviews::getInstance()->getReviews();
//$arDishes = CDishes::getInstance()->getDishes();

$i = 0;
foreach ($arResult['ITEMS'] as $item) {

    if (in_array($item['ID'], $arReviews)) {
        $arResult['ITEMS'][$i]['reviews'] = $arReviews[$item['ID']];
    }

    $item['DISHES'] = false;

    /*
    // @todo запросы в цикле - зло!
    $arFilter['dishType'] = $_REQUEST['dishType'];
    if ($arFilter) {
        $item['DISHES'] = CDishes::getInstance()->getRandomDishesForRestaurant($item['ID'], 0, $arFilter['dishType']);
        if (empty($item['DISHES'])) {
            unset($arResult['ITEMS'][$i]);
            continue;
        }
    } else {
        $item['DISHES'] = CDishes::getInstance()->getRandomDishesForRestaurant($item['ID'], 10);
    }
    */
    $item['DISHES'] = CDishes::getInstance()->getRandomDishesForRestaurant($item['ID'], 10);

    $placeSoon = $item['PROPERTIES']['PLACE_COMINGSOON']['VALUE'] ? true : false;
    $placeClosed = isPlaceOpened($item['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'], $item['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE']) ? false : true;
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