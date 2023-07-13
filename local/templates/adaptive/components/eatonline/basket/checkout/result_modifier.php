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
