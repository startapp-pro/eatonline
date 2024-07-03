<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $USER
 * @var $arResult
 */
// @todo сделать нормально, множественным свойством
$paymentTypes = [
    '1' => $arResult['PLACE']['PROPERTIES']['PLACE_CASH']['VALUE'] ? 'Наличными курьеру' : NULL,
    '3' => $arResult['PLACE']['PROPERTIES']['PLACE_COURIER_CARD']['VALUE'] ? 'Картой курьеру' : NULL,
    '8' => $arResult['PLACE']['PROPERTIES']['PLACE_ACQUIRING']['VALUE'] ? 'Онлайн оплата' : NULL,
    '10' => $arResult['PLACE']['PROPERTIES']['PLACE_SBER_ONLINE']['VALUE'] ? 'Сбербанк онлайн' : NULL,
];

foreach ($paymentTypes as $paymentType => $paymentName) {
    if ($paymentName) {
        $arResult['PLACE']['PAYMENT_TYPES'][$paymentType] = $paymentName;
    }
}

$currentHour = date('H') + 1;
$currentMinute = intval(date('i'));

if ($arResult['PLACE']['PROPERTIES']['PLACE_WORK_TIME']['VALUE']) {

    $currentDay = date('N');
    $placeScheduleToday = $arResult['PLACE']['PROPERTIES']['PLACE_WORK_TIME']['VALUE'][$currentDay - 1];
    preg_match("/^([0-9]{2}):([0-9]{2})-([0-9]{2}):([0-9]{2})/", $placeScheduleToday, $matches);
    $openHour = (int)$matches[1];
    $closeHour = (int)$matches[3];
} else {
    $openHour = $arResult['PLACE']['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'] ? $arResult['PLACE']['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'] : 9;
    $closeHour = $arResult['PLACE']['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'] ? $arResult['PLACE']['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'] : 21;
}

if ($USER->isAuthorized()) {
    $arResult['USER_DATA'] = CUserHelper::getInstance()->getUserData($USER->GetID());
}

// Если идет вторая половина часа - то заказывать будем предлагать уже через час
if ($currentMinute > 29) $currentHour++;

$arResult['CURRENT_HOUR'] = $currentHour;
$arResult['OPEN_HOUR'] = $openHour;
$arResult['CLOSE_HOUR'] = $closeHour;

if ($openHour < $closeHour) { // Закрытие до полуночи
    $arResult['ALLOWED_HOURS'] = ($currentHour < $closeHour) && ($currentHour > $openHour) ? $closeHour - $currentHour : NULL;
} else { // Закрытие после полуночи

    if ($currentHour < $openHour && $currentHour > $closeHour) { // Если текущий час находится между закрытием и открытием (в нерабочее время)
        $arResult['ALLOWED_HOURS'] = NULL;
    } elseif ($currentHour < $closeHour) { // Если текущий час меньше часа закрытия
        $arResult['OPEN_HOUR'] = $currentHour;
        $arResult['ALLOWED_HOURS'] = $closeHour - $currentHour;
    } elseif ($currentHour >= $openHour) { // Если текущий час больше часа открытия
        $arResult['CLOSE_HOUR'] = 24 + $closeHour;
        $arResult['ALLOWED_HOURS'] = 24 - $currentHour + $closeHour;
    }
}

// Проверка - рабочий ли сейчас день у заведения
$arResult['IS_PLACE_CLOSED'] = checkOutputDays($arResult['PLACE']['PROPERTIES']['PLACE_OUTPUTS']['VALUE']) || is_null($arResult['ALLOWED_HOURS']);
if (!$arResult['IS_PLACE_CLOSED']) {
    // Если рабочий - проверяем расписание и часы работы
    $arResult['IS_PLACE_CLOSED'] = CPlaceHelper::isPlaceClosed($arResult['PLACE']['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'], $arResult['PLACE']['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'], $arResult['PLACE']['PROPERTIES']['PLACE_WORK_TIME']['VALUE']);
}

if ($arResult['ORDER_PRICE'] < $arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE']) $arResult['NEED_TO_COMPLETE'] = (double)$arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] - (double)$arResult['ORDER_PRICE'];
