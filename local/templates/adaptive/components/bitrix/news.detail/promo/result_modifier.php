<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $USER
 * @var $arResult
 */

$arResult['PLACE'] = CPlace::getInstance()->getPlaceByID($arResult['PROPERTIES']['BANNER_PLACE']['VALUE']);
$arResult['SECTIONS'] = CDishes::getInstance()->getCategories();