<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
CModule::IncludeModule("iblock");
CModule::IncludeModule("sale");

$arProps = [
    'CLIENT' => '234',
    'PHONE',
    'ADDRESS',
    'PLACE',
    'PEOPLE_NUM' => 2,
    'ORDER_TYPE',
    'FOR_TIME',
    'DEVICE',
    'SOURCE'
];

$orderId = 66145;
$order = \Bitrix\Sale\Order::load($orderId);

$propertyCollection = $order->getPropertyCollection();
foreach ($propertyCollection as $propertyObj) {
    foreach ($arProps as $code => $value)
        if ($propertyObj->getField('CODE') == $code) {
            $propertyObj->setValue($value);
//            var_dump($code);
//            var_dump($value);
//            echo '<br><br>';
        }
}

$order->save();