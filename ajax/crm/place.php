<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

header('Content-Type: text/html; charset=UTF-8');

use Bitrix\Main\Application;

define('STOP_STATISTICS', true);
define('NO_AGENT_CHECK', true);

/** @global $APPLICATION CMain */

if(!CModule::IncludeModule('iblock')) {
    die();
}

$request = Application::getInstance()->getContext()->getRequest();

if ($request->get('action') == 'updatePlace') {

    parse_str($request->get('form'),$arProps);
    $checkboxes = $request->get('checkboxes');

    foreach ($checkboxes as $propertyCode => $propertyValue) {
        $arProps[$propertyCode] = $propertyValue === 'true' ? CEnvironment::getParam($propertyCode) : 0;
    }

    $arFields['DETAIL_TEXT'] = CStringHelper::convertToWin($request->get('placeDetailText'));
    $arFields['PROPERTY_VALUES'] = $arProps;

    foreach ($arProps as $code => $value) {
        $arProps[$code] = CStringHelper::convertToWin($value);
    }

    CPlace::getInstance()->updateElement($request->get('placeID'), ['DETAIL_TEXT' => $arFields['DETAIL_TEXT']]);
    CPlace::getInstance()->updateElementProperties($request->get('placeID'), $arProps);
}