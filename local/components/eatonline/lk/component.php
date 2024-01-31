<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $arParams
 * @var $USER
 */

$arResult['USER_PLACES'] = CPlace::getInstance()->getPlaces([
    'PROPERTY_PLACE_ADMINS' => $USER->GetID()
]);

$arResult['USER_DATA'] = CUserHelper::getInstance()->getUserData();

$this->IncludeComponentTemplate();