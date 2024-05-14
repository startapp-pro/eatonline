<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $APPLICATION
 * @var $arResult
 */

$arResult['PLACE_TYPES'] = CPlace::getInstance()->getPlaceTypes();
$arResult['KITCHENS'] = CCuisines::getInstance()->getCuisines();
$arResult['USER_DATA'] = CUserHelper::getInstance()->getUserData();
$arResult['PLACE_CITY_NAME'] = CCity::getInstance()->getCityByID($arResult['IBLOCK_SECTION_ID'])['NAME'];