<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $USER
 * @var $arResult
 */

if ($userID = $USER->GetId()) {

    if (CUserHelper::getInstance()->isUserAdmin()) {
        $arResult['PLACES'] = CPlace::getInstance()->getPlaces([
            'PROPERTY_PLACE_ADMINS' => $userID,
        ]);
    }
}

$arResult['PLACE_TYPES'] = CPlace::getInstance()->getPlaceTypes();
$arResult['CUISINES'] = CCuisines::getInstance()->getCuisines();
$arResult['CITIES'] = CCity::getInstance()->getAllCities();
$arResult['USER_ORDERS'] = COrder::getInstance()->getOrders([
    'USER_ID' => $userID
]);
$phone = CStringHelper::trimTelephone(CUserHelper::getInstance()->getUserData()['PERSONAL_MOBILE']);

if (!$phone) {
    $phone = CStringHelper::trimTelephone(CUserHelper::getInstance()->getUserData()['LOGIN']);
}
$arResult['USER_PHONE'] = strlen($phone) > 10 ? substr($phone,strlen($phone) - 10) : $phone;

if ($lastOrder = COrder::getInstance()->getLastUserOrder($userID)) {
    if ($lastOrder->getField('STATUS_ID') !== 'F') $arResult['CURRENT_ORDER'] = $lastOrder->getFieldValues();
}