<?
$arResult['REVIEWS'] = CReviews::getInstance()->getReviews();
$arResult['DISHES'] = CDishes::getInstance()->getDishesForPlaceBySections($arResult['ID']);
$arResult['CATEGORIES'] = CDishes::getInstance()->getCategories(array_keys($arResult['DISHES']));

$priorityCategoryID = $arResult['PROPERTIES']['PLACE_MFIRST_PAGE']['VALUE'];

// Если установлен приоритетный вывод категории - ставим ее на первое место
if ($priorityCategoryID && !is_null($arResult['DISHES'][$priorityCategoryID])) {

    CArrayHelper::makePriorityElement($arResult['DISHES'], $priorityCategoryID);
    CArrayHelper::makePriorityElement($arResult['CATEGORIES'], $priorityCategoryID);
}
