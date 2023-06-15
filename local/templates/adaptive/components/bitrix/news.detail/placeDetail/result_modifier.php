<?
$arResult['REVIEWS'] = CReviews::getInstance()->getReviews();
$arResult['DISHES'] = CDishes::getInstance()->getDishesForPlaceBySections($arResult['ID']);
$arResult['CATEGORIES'] = CDishes::getInstance()->getCategories(array_keys($arResult['DISHES']));
