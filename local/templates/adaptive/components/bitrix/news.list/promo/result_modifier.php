<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $USER
 * @var $arResult
 */

$placesIDs = [];
foreach ($arResult['ITEMS'] as $item) {
    $placesIDs[] = $item['PROPERTIES']['BANNER_PLACE']['VALUE'];
}

$arResult['PLACES'] = CPlace::getInstance()->getPlaces(['ID' => $placesIDs]);
$arResult['SECTIONS'] = CDishes::getInstance()->getCategories();