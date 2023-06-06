<?
$arOpenPlaces = [];
$arClosedPlaces = [];

$arReviews = CReviews::getInstance()->getReviews();
// @todo В идеале нужно построить маппинг, чтобы убрать запросы из цикла
// $arDishes = CDishes::getInstance()->getDishes();

$i = 0;
foreach ($arResult['ITEMS'] as $item) {

    if (in_array($item['ID'], $arReviews)) {
        $arResult['ITEMS'][$i]['reviews'] = $arReviews[$item['ID']];
    }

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