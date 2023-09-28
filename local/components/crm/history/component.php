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
use Bitrix\Main\Type\DateTime;

$request = Application::getInstance()->getContext()->getRequest();

if ($request->get('otv') != NULL) {
    CEnvironment::dump('OTV');
}

if ($request->get('status') != NULL) {
    CEnvironment::dump('STATUS_ID');
}

if ($request->get('done') != NULL) {
    CEnvironment::dump('DONE');
}

$arFilter = [
    'PROPERTY_VAL_BY_CODE_PLACE' => CUserHelper::getInstance()->getUserData()['WORK_COMPANY'],
    'STATUS_ID' => ['F', 'C'],
    'ACTIVE' => 'Y',
    'ACTIVE_DATE' => 'Y'
];

if (empty($arParams['from'])) $arParams['from'] = DateTime::createFromTimestamp(strtotime('first day of this month'));
if (empty($arParams['to'])) $arParams['to'] = DateTime::createFromTimestamp(strtotime('now'));

if ($request->get('action') !== NULL) {
    $arFilter['>=DATE_INSERT'] = DateTime::createFromTimestamp(strtotime($request->get('from')));
    $arFilter['<=DATE_INSERT'] = DateTime::createFromTimestamp(strtotime($request->get('to')));
} else {
    $arFilter['>=DATE_INSERT'] = $arParams['from'];
    $arFilter['<=DATE_INSERT'] = $arParams['to'];
}

$arResult['STATUSES'] = COrder::$historyTabs;
$arResult['ORDERS'] = COrder::getInstance()->getOrders($arFilter);

CArrayHelper::resortArrayByField($arResult['ORDERS'], 'STATUS_ID');

$this->IncludeComponentTemplate();