<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $USER
 * @var $arResult
 */

if ($userID = $USER->GetId()) {

    $arResult['PLACES'] = CPlace::getInstance()->getPlaces([
        'PROPERTY_PLACE_ADMINS' => $userID
    ]);

    $arResult['PLACE_TYPES'] = CPlace::getInstance()->getPlaceTypes();
    $arResult['CUISINES'] = CCuisines::getInstance()->getCuisines();
    $arResult['CITIES'] = CCity::getInstance()->getAllCities();
}