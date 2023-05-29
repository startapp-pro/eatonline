<?
$arOpenPlaces = [];
$arClosedPlaces = [];

foreach ($arResult['ITEMS'] as $item) {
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
}

$arResult['ITEMS'] = array_merge($arOpenPlaces, $arClosedPlaces);