<?
/**
 * @var $APPLICATION
 * @var $arResult
 */
if ($arResult['ACTIVE'] == 'N') {
    Bitrix\Iblock\Component\Tools::process404(
        'Ќе найден',
        true,
        true,
        true,
        false
    );
}
$tmp = CCuisines::getInstance()->getCuisines();
if (!empty($tmp)) 
    foreach ($tmp as $cat) {
        $arResult['COUCINES'][$cat['ID']] = $cat;
    }


$arResult['DISHES'] = CDishes::getInstance()->getDishesForPlaceBySections($arResult['ID']);
$arResult['CATEGORIES'] = [];

if ($arResult['DISHES']) {
    $arResult['CATEGORIES'] = CDishes::getInstance()->getCategories(array_keys($arResult['DISHES']));
}

$priorityCategoryID = $arResult['PROPERTIES']['PLACE_MFIRST_PAGE']['VALUE'];

// ≈сли установлен приоритетный вывод категории - ставим ее на первое место
if ($priorityCategoryID && !is_null($arResult['DISHES'][$priorityCategoryID])) {

    CArrayHelper::makePriorityElement($arResult['DISHES'], $priorityCategoryID);
    CArrayHelper::makePriorityElement($arResult['CATEGORIES'], $priorityCategoryID);
}

// ѕроверка - рабочий ли сейчас день у заведени€
$arResult['IS_PLACE_CLOSED'] = checkOutputDays($arResult['PROPERTIES']['PLACE_OUTPUTS']['VALUE']);
if (!$arResult['IS_PLACE_CLOSED']) {
    // ≈сли рабочий - провер€ем расписание и часы работы
    $arResult['IS_PLACE_CLOSED'] = CPlaceHelper::isPlaceClosed($arResult['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'], $arResult['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'], $arResult['PROPERTIES']['PLACE_WORK_TIME']['VALUE']);
}

$arResult['IS_PLACE_COMING_SOON'] = $arResult['PROPERTIES']['PLACE_COMINGSOON']['VALUE'];
$arResult['PLACE_WITHOUT_ONLINE'] = $arResult['PROPERTIES']['PLACE_WITHOUT_ONLINE']['VALUE'];

$arResult['REVIEWS'] = CReviews::getInstance()->getReviewsForPlace($arResult['ID']);

foreach ($arResult['REVIEWS'] as $review) {
    $placeEvals[] = intval($review['PROPERTIES']['REVIEW_RATE']['VALUE']);
}

$arResult['REVIEWS_COUNT'] = count($arResult['REVIEWS']);
$arResult['RATING'] = number_format(array_sum($placeEvals)/count($placeEvals), 1, '.', ',');
$arResult['MAX_RATING'] = max($placeEvals);

$arResult['CITIES'] = citiesInfo();