<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $APPLICATION
 * @var $arResult
 */

$arResult['PLACE_TYPES'] = CPlace::getInstance()->getPlaceTypes();
$arResult['CUISINES'] = CCuisines::getInstance()->getCuisines();
$arResult['USER_DATA'] = CUserHelper::getInstance()->getUserData();