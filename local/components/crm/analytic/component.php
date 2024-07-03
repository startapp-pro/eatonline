<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var CBitrixComponent $this
 * @var array $arParams
 * @var array $arResult
 * @var string $componentPath
 * @var string $componentName
 * @var string $componentTemplate
 * @global CUser $USER
 * @global CMain $APPLICATION
 */

use Bitrix\Main\Application;
$request = Application::getInstance()->getContext()->getRequest();

if (!CModule::IncludeModule("iblock")) {
    $this->abortResultCache();
    return;
}

$placeName = CUserHelper::getInstance()->getUserData()['WORK_COMPANY'];

$arResult['ORDERS'] = COrder::getInstance()->getOrders([
    'PROPERTY_VAL_BY_CODE_PLACE' => $placeName,
    'STATUS_ID' => ['F', 'C']
]);

$i = 0;

CArrayHelper::resortArrayByDates($arResult['ORDERS']);

$arResult['RESUSTAT'] = COrder::getOrdersStatistic($arResult['ORDERS']['BY_DAYS']);
$arResult['RESUTSTATMONTH'] = COrder::getOrdersStatistic($arResult['ORDERS']['BY_MONTHS']);

$this->IncludeComponentTemplate();