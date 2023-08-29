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

    $placeID = $request->get('placeID');

    parse_str($request->get('form'),$arProps);
    $checkboxes = $request->get('checkboxes');

    foreach ($checkboxes as $propertyCode => $propertyValue) {
        $arProps[$propertyCode] = $propertyValue === 'true' ? CEnvironment::getParam($propertyCode) : 0;
    }
    $schedule = json_decode($request->get('schedule'));

    $arFields['DETAIL_TEXT'] = CStringHelper::convertToWin($request->get('placeDetailText'));
    $arFields['PROPERTY_VALUES'] = $arProps;

    foreach ($arProps as $code => $value) {
        $arProps[$code] = CStringHelper::convertToWin($value);
    }

    // $times - начало и конец рабочего дн€
    $arSchedule = [];
    foreach ($schedule as $key => $times) {
        $arSchedule[$key]['VALUE'] = empty($times) ? 'N' : $times;
        $arSchedule[$key]['DESCRIPTION'] = CDateTimeHelper::getWeekDay($key);
    }

    // ѕодготовка данных дл€ записи тегов категорий блюд заведени€
    $arTags = [];
    foreach ($arFields['PROPERTY_VALUES']['TYPES_OF_DISHES'] as $key => $category) {
        $arTags[$key]['VALUE'] = empty($category) ? '' : $category;
    }

    $arProps['PLACE_WORK_TIME'] = $arSchedule;
    $arProps['TYPES_OF_DISHES'] = $arTags;

    // CIBlockElement::SetPropertyValueCode($placeID, 'PLACE_WORK_TIME', $arSchedule);
    CPlace::getInstance()->updateElement($placeID, ['DETAIL_TEXT' => $arFields['DETAIL_TEXT']]);
    CPlace::getInstance()->updateElementProperties($placeID, $arProps);
}