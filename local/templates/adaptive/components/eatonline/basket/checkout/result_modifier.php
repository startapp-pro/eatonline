<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $arResult
 */
// @todo сделать нормально, множественным свойством
$paymentTypes = [
    'courierCash' => $arResult['PLACE']['PROPERTIES']['PLACE_CASH']['VALUE'] ? 'Наличными курьеру' : NULL,
    'courierCard' => $arResult['PLACE']['PROPERTIES']['PLACE_COURIER_CARD']['VALUE'] ? 'Картой курьеру' : NULL,
    'card' => $arResult['PLACE']['PROPERTIES']['PLACE_ACQUIRING']['VALUE'] ? 'Онлайн оплата' : NULL,
    'sberPay' => $arResult['PLACE']['PROPERTIES']['PLACE_SBER_ONLINE']['VALUE'] ? 'Сбербанк онлайн' : NULL,
];

foreach ($paymentTypes as $paymentType => $paymentName) {
    if ($paymentName) {
        $arResult['PLACE']['PAYMENT_TYPES'][$paymentType] = $paymentName;
    }
}

$currentHour = date('H') + 1;
$currentMinute = date('i');
$openHour = $arResult['PLACE']['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'] ? $arResult['PLACE']['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'] : 9;
$closeHour = $arResult['PLACE']['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'] ? $arResult['PLACE']['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'] : 21;

if ($USER->isAuthorized()) {
    $arResult['USER_DATA'] = CUserHelper::getInstance()->getUserData($USER->GetID());
}

// Если идет вторая половина часа - то заказывать будем предлагать уже через час
if ($currentMinute > 29) $currentHour++;

$arResult['CURRENT_HOUR'] = $currentHour;
$arResult['OPEN_HOUR'] = $openHour;
$arResult['CLOSE_HOUR'] = $closeHour;
$arResult['ALLOWED_HOURS'] = ($currentHour < $closeHour) ? $closeHour - $currentHour : NULL;

// Проверка - рабочий ли сейчас день у заведения
$arResult['IS_PLACE_CLOSED'] = checkOutputDays($arResult['PLACE']['PROPERTIES']['PLACE_OUTPUTS']['VALUE']);
if (!$arResult['IS_PLACE_CLOSED']) {
    // Если рабочий - проверяем расписание и часы работы
    $arResult['IS_PLACE_CLOSED'] = CPlaceHelper::isPlaceClosed($arResult['PLACE']['PROPERTIES']['PLACE_OPEN_HOUR']['VALUE'], $arResult['PLACE']['PROPERTIES']['PLACE_CLOSE_HOUR']['VALUE'], $arResult['PLACE']['PROPERTIES']['PLACE_WORK_TIME']['VALUE']);
}

if ($arResult['ORDER_PRICE'] < $arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE']) $arResult['NEED_TO_COMPLETE'] = (double)$arResult['PLACE']['PROPERTIES']['PLACE_MIN_ORDER']['VALUE'] - (double)$arResult['ORDER_PRICE'];
