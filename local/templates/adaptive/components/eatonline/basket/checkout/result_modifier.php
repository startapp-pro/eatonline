<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/**
 * @var $arResult
 */
// @todo сделать нормально, множественным свойством
$paymentTypes = [
    'courierCash' => $arResult['PLACE']['PROPERTY_PLACE_CASH_VALUE'] ? 'Наличными курьеру' : NULL,
    'courierCard' => $arResult['PLACE']['PROPERTY_PLACE_COURIER_CARD_VALUE'] ? 'Картой курьеру' : NULL,
    'card' => $arResult['PLACE']['PROPERTY_PLACE_ACQUIRING_VALUE'] ? 'Онлайн оплата' : NULL,
    'sberPay' => $arResult['PLACE']['PROPERTY_PLACE_SBER_ONLINE_VALUE'] ? 'Сбербанк онлайн' : NULL,
];

foreach ($paymentTypes as $paymentType => $paymentName) {
    if ($paymentName) {
        $arResult['PLACE']['PAYMENT_TYPES'][$paymentType] = $paymentName;
    }
}

$currentHour = date('H') + 1;
$currentMinute = date('i');
$openHour = $arResult['PLACE']['PROPERTY_PLACE_OPEN_HOUR_VALUE'] ? $arResult['PLACE']['PROPERTY_PLACE_OPEN_HOUR_VALUE'] : 9;
$closeHour = $arResult['PLACE']['PROPERTY_PLACE_CLOSE_HOUR_VALUE'] ? $arResult['PLACE']['PROPERTY_PLACE_CLOSE_HOUR_VALUE'] : 21;

// Если идет вторая половина часа - то заказывать будем предлагать уже через час
if ($currentMinute > 29) $currentHour++;

$arResult['CURRENT_HOUR'] = $currentHour;
$arResult['OPEN_HOUR'] = $openHour;
$arResult['CLOSE_HOUR'] = $closeHour;
$arResult['ALLOWED_HOURS'] = ($currentHour < $closeHour) ? $closeHour - $currentHour : NULL;
$arResult['IS_PLACE_CLOSED'] = CPlaceHelper::isPlaceClosed($arResult['PLACE']['PROPERTY_PLACE_OPEN_HOUR_VALUE'], $arResult['PLACE']['PROPERTY_PLACE_CLOSE_HOUR_VALUE']);

if ($arResult['ORDER_PRICE'] < $arResult['PLACE']['PROPERTY_PLACE_MIN_ORDER_VALUE']) $arResult['NEED_TO_COMPLETE'] = (double)$arResult['PLACE']['PROPERTY_PLACE_MIN_ORDER_VALUE'] - (double)$arResult['ORDER_PRICE'];
