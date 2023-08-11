<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

// header('Content-Type: text/html; charset=UTF-8');

use Bitrix\Main\Application;

define('STOP_STATISTICS', true);
define('NO_AGENT_CHECK', true);

/** @global $APPLICATION CMain */

if(!CModule::IncludeModule('iblock')) {
    die();
}

$request = Application::getInstance()->getContext()->getRequest();

if ($request->get('action') == 'updatePlace') {

    parse_str($request->get('form'),$arFields);
    $checkboxes = $request->get('checkboxes');

    foreach ($checkboxes as $propertyCode => $propertyValue) {
        $arFields[$propertyCode] = $propertyValue === 'true' ? 1 : 0;
    }

    CIBlockElement::SetPropertyValuesEx($request->get('placeID'), CPlace::$iBlockId, $arFields);
}