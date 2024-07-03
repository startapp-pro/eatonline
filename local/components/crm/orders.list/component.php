<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
* Bitrix vars
* @global CUser $USER
* @global CMain $APPLICATION
* @var array $arParams
* @var array $arResult
* @var CBitrixComponent $this
*/

// Формирование табов
$arResult['TABS'] = COrder::$desktopTabs;
$arResult['TAB_NAMES'] = CEnvironment::isMobile() ? COrder::$mobileTabsNames : COrder::$desktopTabsNames;

// Для мобильной версии. Если не передан tab - показываем первый.
if (!empty($arParams['TAB'])) {
    $arResult['TAB'] = $arParams['TAB'];
} elseif (CEnvironment::getCookie('tab') !== NULL) {
    $arResult['TAB'] = CEnvironment::getCookie('tab');
} else {
    $arResult['TAB'] = 0;
}

$placeData = CPlace::getInstance()->getPlaceByID($arParams['PLACE']);

// Получение заказов @todo как нибудь отрефакторить под метод getOrders()
$arResult['ORDERS'] = COrder::getInstance()->getOrdersForPlace($placeData['ID']);

$arResult['deliveryRest'] = $placeData['PROPERTIES']['PLACE_DELIVERY']['VALUE'];
// Получение списка ответственных
$arResult['RESPONSIBLE_USERS'] = $placeData['PROPERTIES']['PLACE_ADMINS']['VALUE'];

$this->IncludeComponentTemplate();